@extends('layouts.app')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <h1 class="text-2xl font-semibold text-slate-900">Penalty History</h1>
                <p class="mt-2 text-sm text-slate-500">Review penalty charges and update payment status.</p>
            </div>
        </div>

        <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-slate-600">
                    <tr>
                        <th class="px-4 py-4 text-left font-medium">Member</th>
                        <th class="px-4 py-4 text-left font-medium">Borrow Date</th>
                        <th class="px-4 py-4 text-left font-medium">Amount</th>
                        <th class="px-4 py-4 text-left font-medium">Payment Status</th>
                        <th class="px-4 py-4 text-right font-medium">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse($penalties as $penalty)
                        <tr>
                            <td class="px-4 py-4">{{ $penalty->borrowTransaction->member->name }}</td>
                            <td class="px-4 py-4">{{ $penalty->borrowTransaction->borrow_date->format('M d, Y') }}</td>
                            <td class="px-4 py-4">₱{{ number_format($penalty->amount, 2) }}</td>
                            <td class="px-4 py-4">
                                <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $penalty->paid ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                    {{ $penalty->paid ? 'Paid' : 'Unpaid' }}
                                </span>
                            </td>
                            <td class="px-4 py-4 text-right">
                                <form action="{{ route('penalties.update', $penalty) }}" method="POST" class="inline-block">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="paid" value="{{ $penalty->paid ? 0 : 1 }}">
                                    <button type="submit" class="inline-flex rounded-xl {{ $penalty->paid ? 'bg-slate-100 text-slate-700 hover:bg-slate-200' : 'bg-emerald-600 text-white hover:bg-emerald-500' }} px-3 py-2 text-sm">
                                        {{ $penalty->paid ? 'Mark Unpaid' : 'Mark Paid' }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-10 text-center text-slate-500">No penalty transactions recorded.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
