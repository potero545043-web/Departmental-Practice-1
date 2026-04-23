@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-3xl rounded-3xl border border-slate-200 bg-white p-8 shadow-sm">
        <h1 class="text-2xl font-semibold text-slate-900">New Borrow Transaction</h1>
        <p class="mt-2 text-sm text-slate-500">Select a member, choose book(s), and record borrow dates.</p>

        <form action="{{ route('borrows.store') }}" method="POST" class="mt-8 space-y-5">
            @csrf
            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700" for="member_id">Member</label>
                <select id="member_id" name="member_id" required class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 focus:border-slate-500 focus:outline-none">
                    <option value="">Choose a member</option>
                    @foreach($members as $member)
                        <option value="{{ $member->id }}" {{ old('member_id') == $member->id ? 'selected' : '' }}>{{ $member->name }} ({{ $member->email }})</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700" for="books">Book(s)</label>
                <select id="books" name="books[]" multiple required class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 focus:border-slate-500 focus:outline-none">
                    @foreach($books as $book)
                        <option value="{{ $book->id }}" {{ collect(old('books', []))->contains($book->id) ? 'selected' : '' }}>{{ $book->title }} — {{ $book->author }} ({{ $book->copies_available }} available)</option>
                    @endforeach
                </select>
                <p class="mt-2 text-sm text-slate-500">Hold CTRL (or CMD) to select more than one book.</p>
            </div>

            <div class="grid gap-4 md:grid-cols-2">
                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700" for="borrow_date">Borrow Date</label>
                    <input id="borrow_date" name="borrow_date" type="date" value="{{ old('borrow_date', now()->format('Y-m-d')) }}" required class="w-full rounded-2xl border border-slate-300 px-4 py-3 text-sm text-slate-900 focus:border-slate-500 focus:outline-none" />
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700" for="due_date">Due Date</label>
                    <input id="due_date" name="due_date" type="date" value="{{ old('due_date', now()->addDays(7)->format('Y-m-d')) }}" required class="w-full rounded-2xl border border-slate-300 px-4 py-3 text-sm text-slate-900 focus:border-slate-500 focus:outline-none" />
                </div>
            </div>

            <div class="flex flex-wrap gap-3 pt-2">
                <a href="{{ route('borrows.index') }}" class="rounded-xl border border-slate-200 px-5 py-3 text-sm text-slate-700 hover:bg-slate-50">Cancel</a>
                <button type="submit" class="rounded-xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white hover:bg-slate-800">Save Transaction</button>
            </div>
        </form>
    </div>
@endsection
