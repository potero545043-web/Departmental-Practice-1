@extends('layouts.app')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <h1 class="text-2xl font-semibold text-slate-900">Book Management</h1>
                <p class="mt-2 text-sm text-slate-500">Add, edit, and delete books in the catalog.</p>
            </div>
            <a href="{{ route('books.create') }}" class="inline-flex items-center justify-center rounded-xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white hover:bg-slate-800">
                Add Book
            </a>
        </div>

        <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-slate-600">
                    <tr>
                        <th class="px-4 py-4 text-left font-medium">Title</th>
                        <th class="px-4 py-4 text-left font-medium">Author</th>
                        <th class="px-4 py-4 text-left font-medium">Category</th>
                        <th class="px-4 py-4 text-left font-medium">Copies</th>
                        <th class="px-4 py-4 text-right font-medium">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse($books as $book)
                        <tr>
                            <td class="px-4 py-4">{{ $book->title }}</td>
                            <td class="px-4 py-4">{{ $book->author }}</td>
                            <td class="px-4 py-4">{{ $book->category }}</td>
                            <td class="px-4 py-4">{{ $book->copies_available }}</td>
                            <td class="px-4 py-4 text-right">
                                <a href="{{ route('books.edit', $book) }}" class="mr-2 inline-flex rounded-xl border border-slate-200 bg-slate-100 px-3 py-2 text-slate-700 hover:bg-slate-200">Edit</a>
                                <form action="{{ route('books.destroy', $book) }}" method="POST" class="inline-block" onsubmit="return confirm('Delete this book?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex rounded-xl bg-rose-500 px-3 py-2 text-white hover:bg-rose-400">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-10 text-center text-slate-500">No books available yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
