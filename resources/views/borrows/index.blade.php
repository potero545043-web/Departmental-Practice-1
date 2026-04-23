@extends('layouts.app')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <h1 class="text-2xl font-semibold text-slate-900">Borrowing Records</h1>
                <p class="mt-2 text-sm text-slate-500">Track borrow details, return status, and overdue penalties.</p>
            </div>
            <a href="{{ route('borrows.create') }}" class="inline-flex items-center justify-center rounded-xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white hover:bg-slate-800">
                New Borrow
            </a>
        </div>

        <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-slate-600">
                    <tr>
                        <th class="px-4 py-4 text-left font-medium">Member</th>
                        <th class="px-4 py-4 text-left font-medium">Books</th>
                        <th class="px-4 py-4 text-left font-medium">Borrow Date</th>
                        <th class="px-4 py-4 text-left font-medium">Due Date</th>
                        <th class="px-4 py-4 text-left font-medium">Return Date</th>
                        <th class="px-4 py-4 text-left font-medium">Status</th>
                        <th class="px-4 py-4 text-right font-medium">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse($borrows as $borrow)
                        <tr>
                            <td class="px-4 py-4">{{ $borrow->member->name }}</td>
                            <td class="px-4 py-4">{{ $borrow->books->pluck('title')->join(', ') }}</td>
                            <td class="px-4 py-4">{{ $borrow->borrow_date->format('M d, Y') }}</td>
                            <td class="px-4 py-4">{{ $borrow->due_date->format('M d, Y') }}</td>
                            <td class="px-4 py-4">{{ $borrow->return_date ? $borrow->return_date->format('M d, Y') : 'Pending' }}</td>
                            <td class="px-4 py-4">
                                <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $borrow->status_label === 'Overdue' ? 'bg-rose-100 text-rose-700' : ($borrow->status_label === 'Returned' ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-700') }}">
                                    {{ $borrow->status_label }}
                                </span>
                            </td>
                            <td class="px-4 py-4 text-right">
                                <a href="{{ route('borrows.edit', $borrow) }}" class="inline-flex rounded-xl border border-slate-200 bg-slate-100 px-3 py-2 text-slate-700 hover:bg-slate-200">Process Return</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-10 text-center text-slate-500">No borrow transactions recorded yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
