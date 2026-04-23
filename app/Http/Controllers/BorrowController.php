<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BorrowTransaction;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class BorrowController extends Controller
{
    public function index()
    {
        return view('borrows.index', [
            'borrows' => BorrowTransaction::with(['member', 'books', 'penalty'])->orderByDesc('borrow_date')->get(),
        ]);
    }

    public function create()
    {
        return view('borrows.create', [
            'members' => Member::orderBy('name')->get(),
            'books' => Book::where('copies_available', '>', 0)->orderBy('title')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'member_id' => 'required|exists:members,id',
            'books' => 'required|array|min:1',
            'books.*' => 'required|exists:books,id',
            'borrow_date' => 'required|date',
            'due_date' => 'required|date|after_or_equal:borrow_date',
        ]);

        /** @var \Illuminate\Database\Eloquent\Collection<int, Book> $books */
        $books = Book::query()->whereIn('id', $request->books)->get();

        foreach ($books as $book) {
            if ($book->copies_available < 1) {
                return back()->withErrors(['books' => "Book {$book->title} is not available."])->withInput();
            }
        }

        $status = Carbon::parse($request->due_date)->isPast() ? 'Overdue' : 'Borrowed';

        $borrow = BorrowTransaction::create([
            'member_id' => $request->member_id,
            'borrow_date' => $request->borrow_date,
            'due_date' => $request->due_date,
            'status' => $status,
        ]);

        $borrow->books()->attach($books->pluck('id')->toArray());

        foreach ($books as $book) {
            $book->decrement('copies_available');
        }

        return redirect()->route('borrows.index')->with('success', 'Borrow transaction saved successfully.');
    }

    public function edit(BorrowTransaction $borrow)
    {
        return view('borrows.edit', [
            'borrow' => $borrow->load(['member', 'books', 'penalty']),
        ]);
    }

    public function update(Request $request, BorrowTransaction $borrow)
    {
        $request->validate([
            'return_date' => 'required|date',
        ]);

        $returnDate = Carbon::parse($request->return_date);

        if ($returnDate->lt($borrow->borrow_date)) {
            return back()->withErrors(['return_date' => 'Return date cannot be earlier than borrow date.']);
        }

        if (! $borrow->return_date) {
            foreach ($borrow->books as $book) {
                $book->increment('copies_available');
            }
        }

        $borrow->update([
            'return_date' => $returnDate->toDateString(),
            'status' => $returnDate->greaterThan($borrow->due_date) ? 'Overdue' : 'Returned',
        ]);

        if ($returnDate->greaterThan($borrow->due_date)) {
            $days = $returnDate->diffInDays($borrow->due_date);
            $borrow->penalty()->updateOrCreate([], [
                'amount' => $days * 10,
                'paid' => false,
            ]);
        }

        return redirect()->route('borrows.index')->with('success', 'Return date recorded successfully.');
    }
}
