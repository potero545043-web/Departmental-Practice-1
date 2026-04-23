@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-2xl rounded-3xl border border-slate-200 bg-white p-8 shadow-sm">
        <h1 class="text-2xl font-semibold text-slate-900">Edit Book</h1>
        <p class="mt-2 text-sm text-slate-500">Update the book fields and save your changes.</p>

        <form action="{{ route('books.update', $book) }}" method="POST" class="mt-8 space-y-5">
            @csrf
            @method('PUT')
            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700" for="title">Book Title</label>
                <input id="title" name="title" value="{{ old('title', $book->title) }}" required class="w-full rounded-2xl border border-slate-300 px-4 py-3 text-sm text-slate-900 focus:border-slate-500 focus:outline-none" />
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700" for="author">Author</label>
                <input id="author" name="author" value="{{ old('author', $book->author) }}" required class="w-full rounded-2xl border border-slate-300 px-4 py-3 text-sm text-slate-900 focus:border-slate-500 focus:outline-none" />
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700" for="category">Category</label>
                <input id="category" name="category" value="{{ old('category', $book->category) }}" required class="w-full rounded-2xl border border-slate-300 px-4 py-3 text-sm text-slate-900 focus:border-slate-500 focus:outline-none" />
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700" for="copies_available">Copies Available</label>
                <input id="copies_available" name="copies_available" type="number" min="0" value="{{ old('copies_available', $book->copies_available) }}" required class="w-full rounded-2xl border border-slate-300 px-4 py-3 text-sm text-slate-900 focus:border-slate-500 focus:outline-none" />
            </div>

            <div class="flex flex-wrap gap-3 pt-2">
                <a href="{{ route('books.index') }}" class="rounded-xl border border-slate-200 px-5 py-3 text-sm text-slate-700 hover:bg-slate-50">Cancel</a>
                <button type="submit" class="rounded-xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white hover:bg-slate-800">Update Book</button>
            </div>
        </form>
    </div>
@endsection
