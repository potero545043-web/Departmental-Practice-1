@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-3xl rounded-3xl border border-slate-200 bg-white p-8 shadow-sm">
        <h1 class="text-2xl font-semibold text-slate-900">Process Return</h1>
        <p class="mt-2 text-sm text-slate-500">Record a return date and review borrower information.</p>

        <div class="mt-6 rounded-3xl border border-slate-200 bg-slate-50 p-6">
            <div class="grid gap-4 md:grid-cols-2">
                <div>
                    <p class="text-sm font-medium text-slate-500">Member</p>
                    <p class="mt-1 text-slate-900">{{ $borrow->member->name }}</p>
                </div>
                <div>
                    <p class="text-sm font-medium text-slate-500">Books</p>
                    <p class="mt-1 text-slate-900">{{ $borrow->books->pluck('title')->join(', ') }}</p>
                </div>
                <div>
                    <p class="text-sm font-medium text-slate-500">Borrow Date</p>
                    <p class="mt-1 text-slate-900">{{ $borrow->borrow_date->format('M d, Y') }}</p>
                </div>
                <div>
                    <p class="text-sm font-medium text-slate-500">Due Date</p>
                    <p class="mt-1 text-slate-900">{{ $borrow->due_date->format('M d, Y') }}</p>
                </div>
            </div>
        </div>

        <form action="{{ route('borrows.update', $borrow) }}" method="POST" class="mt-8 space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700" for="return_date">Return Date</label>
                <input id="return_date" name="return_date" type="date" value="{{ old('return_date', $borrow->return_date?->format('Y-m-d') ?? now()->format('Y-m-d')) }}" required class="w-full rounded-2xl border border-slate-300 px-4 py-3 text-sm text-slate-900 focus:border-slate-500 focus:outline-none" />
            </div>

            <div class="space-y-2 rounded-3xl border border-slate-200 bg-slate-50 p-5">
                <p class="text-sm font-medium text-slate-500">Current Status</p>
                <p class="text-slate-900">{{ $borrow->status_label }}</p>
            </div>

            @if($borrow->penalty)
                <div class="rounded-3xl border border-rose-200 bg-rose-50 p-5 text-slate-700">
                    <p class="text-sm font-semibold text-rose-700">Penalty Notice</p>
                    <p class="mt-1 text-sm">Amount due: ₱{{ number_format($borrow->penalty->amount, 2) }}</p>
                    <p class="text-sm text-slate-500">Payment status: {{ $borrow->penalty->paid ? 'Paid' : 'Unpaid' }}</p>
                </div>
            @endif

            <div class="flex flex-wrap gap-3 pt-2">
                <a href="{{ route('borrows.index') }}" class="rounded-xl border border-slate-200 px-5 py-3 text-sm text-slate-700 hover:bg-slate-50">Back to List</a>
                <button type="submit" class="rounded-xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white hover:bg-slate-800">Save Return</button>
            </div>
        </form>
    </div>
@endsection
