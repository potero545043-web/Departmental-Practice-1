@extends('layouts.app')

@section('content')
    <div class="flex flex-col gap-6">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-3xl font-semibold text-slate-900">Orders</h1>
                <p class="text-sm text-slate-500">Review all orders and their payment status.</p>
            </div>
            <a href="{{ route('orders.create') }}" class="inline-flex items-center justify-center rounded-xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white transition hover:bg-slate-800">Create New Order</a>
        </div>

        <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-slate-700">
                    <tr>
                        <th class="px-6 py-4 font-medium">Order #</th>
                        <th class="px-6 py-4 font-medium">Customer</th>
                        <th class="px-6 py-4 font-medium">Total</th>
                        <th class="px-6 py-4 font-medium">Status</th>
                        <th class="px-6 py-4 font-medium">Placed</th>
                        <th class="px-6 py-4 font-medium">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 bg-white">
                    @forelse($orders as $order)
                        <tr>
                            <td class="px-6 py-4 font-medium text-slate-900">#{{ $order->id }}</td>
                            <td class="px-6 py-4 text-slate-700">{{ $order->customer->name }}</td>
                            <td class="px-6 py-4 text-slate-700">₱{{ number_format($order->total_amount, 2) }}</td>
                            <td class="px-6 py-4 text-slate-700">{{ $order->status }}</td>
                            <td class="px-6 py-4 text-slate-700">{{ $order->created_at->format('M j, Y') }}</td>
                            <td class="px-6 py-4">
                                <a href="{{ route('orders.show', $order) }}" class="inline-flex rounded-xl border border-slate-200 bg-slate-100 px-3 py-2 text-slate-700 hover:bg-slate-200">View</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-slate-500">No orders recorded yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
