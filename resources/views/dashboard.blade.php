@extends('layouts.app')

@section('content')
    <div class="space-y-6">
        <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <h1 class="text-3xl font-semibold text-slate-900">Dashboard</h1>
            <p class="mt-2 text-sm text-slate-500">Monitor books, members, borrowing records, returns, and penalties from one place.</p>
        </div>

        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Books</p>
                <p class="mt-4 text-4xl font-semibold text-slate-900">{{ $books }}</p>
            </div>
            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Members</p>
                <p class="mt-4 text-4xl font-semibold text-slate-900">{{ $members }}</p>
            </div>
            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Borrow Records</p>
                <p class="mt-4 text-4xl font-semibold text-slate-900">{{ $borrows }}</p>
            </div>
            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Penalties</p>
                <p class="mt-4 text-4xl font-semibold text-slate-900">{{ $penalties }}</p>
            </div>
        </div>

        <div class="grid gap-4 lg:grid-cols-3">
            <a href="{{ route('books.index') }}" class="rounded-3xl border border-slate-200 bg-slate-900 px-6 py-8 text-white shadow-sm transition hover:bg-slate-800">
                Manage Books
            </a>
            <a href="{{ route('members.index') }}" class="rounded-3xl border border-slate-200 bg-slate-900 px-6 py-8 text-white shadow-sm transition hover:bg-slate-800">
                Manage Members
            </a>
            <a href="{{ route('borrows.index') }}" class="rounded-3xl border border-slate-200 bg-slate-900 px-6 py-8 text-white shadow-sm transition hover:bg-slate-800">
                Borrowing & Returns
            </a>
        </div>
    </div>
@endsection
