@extends('layouts.app')

@section('content')
    <div class="flex flex-col gap-6">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-3xl font-semibold text-slate-900">Payments</h1>
                <p class="text-sm text-slate-500">Track payment records and update their status.</p>
            </div>
            <a href="{{ route('payments.create') }}" class="inline-flex items-center justify-center rounded-xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white transition hover:bg-slate-800">Add Payment</a>
        </div>

        <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-slate-700">
                    <tr>
                        <th class="px-6 py-4 font-medium">Order</th>
                        <th class="px-6 py-4 font-medium">Customer</th>
                        <th class="px-6 py-4 font-medium">Amount</th>
                        <th class="px-6 py-4 font-medium">Method</th>
                        <th class="px-6 py-4 font-medium">Status</th>
                        <th class="px-6 py-4 font-medium">Recorded</th>
                        <th class="px-6 py-4 font-medium">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 bg-white">
                    @forelse($payments as $payment)
                        <tr>
                            <td class="px-6 py-4 font-medium text-slate-900">#{{ $payment->order->id }}</td>
                            <td class="px-6 py-4 text-slate-700">{{ $payment->order->customer->name }}</td>
                            <td class="px-6 py-4 text-slate-700">₱{{ number_format($payment->amount, 2) }}</td>
                            <td class="px-6 py-4 text-slate-700">{{ $payment->method }}</td>
                            <td class="px-6 py-4 text-slate-700">{{ $payment->paid ? 'Paid' : 'Unpaid' }}</td>
                            <td class="px-6 py-4 text-slate-700">{{ $payment->created_at->format('M j, Y') }}</td>
                            <td class="px-6 py-4">
                                <form action="{{ route('payments.update', $payment) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="rounded-xl border border-slate-200 bg-slate-100 px-3 py-2 text-slate-700 hover:bg-slate-200">Toggle Status</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-10 text-center text-slate-500">No payment records found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
