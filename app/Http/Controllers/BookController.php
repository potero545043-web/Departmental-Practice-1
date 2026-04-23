<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index()
    {
        return view('books.index', [
            'books' => Book::orderBy('title')->get(),
        ]);
    }

    public function create()
    {
        return view('books.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'copies_available' => 'required|integer|min:0',
        ]);

        Book::create($request->only(['title', 'author', 'category', 'copies_available']));

        return redirect()->route('books.index')->with('success', 'Book added successfully.');
    }

    public function edit(Book $book)
    {
        return view('books.edit', compact('book'));
    }

    public function update(Request $request, Book $book)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'copies_available' => 'required|integer|min:0',
        ]);

        $book->update($request->only(['title', 'author', 'category', 'copies_available']));

        return redirect()->route('books.index')->with('success', 'Book updated successfully.');
    }

    public function destroy(Book $book)
    {
        $book->borrowTransactions()->detach();
        $book->delete();

        return redirect()->route('books.index')->with('success', 'Book removed successfully.');
    }
}
