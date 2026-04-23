@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-2xl rounded-3xl border border-slate-200 bg-white p-8 shadow-sm">
        <h1 class="text-2xl font-semibold text-slate-900">Add New Book</h1>
        <p class="mt-2 text-sm text-slate-500">Enter book details below and save to the library catalog.</p>

        <form action="{{ route('books.store') }}" method="POST" class="mt-8 space-y-5">
            @csrf
            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700" for="title">Book Title</label>
                <input id="title" name="title" value="{{ old('title') }}" required class="w-full rounded-2xl border border-slate-300 px-4 py-3 text-sm text-slate-900 focus:border-slate-500 focus:outline-none" />
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700" for="author">Author</label>
                <input id="author" name="author" value="{{ old('author') }}" required class="w-full rounded-2xl border border-slate-300 px-4 py-3 text-sm text-slate-900 focus:border-slate-500 focus:outline-none" />
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700" for="category">Category</label>
                <input id="category" name="category" value="{{ old('category') }}" required class="w-full rounded-2xl border border-slate-300 px-4 py-3 text-sm text-slate-900 focus:border-slate-500 focus:outline-none" />
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700" for="copies_available">Copies Available</label>
                <input id="copies_available" name="copies_available" type="number" min="0" value="{{ old('copies_available', 1) }}" required class="w-full rounded-2xl border border-slate-300 px-4 py-3 text-sm text-slate-900 focus:border-slate-500 focus:outline-none" />
            </div>

            <div class="flex flex-wrap gap-3 pt-2">
                <a href="{{ route('books.index') }}" class="rounded-xl border border-slate-200 px-5 py-3 text-sm text-slate-700 hover:bg-slate-50">Cancel</a>
                <button type="submit" class="rounded-xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white hover:bg-slate-800">Save Book</button>
            </div>
        </form>
    </div>
@endsection
