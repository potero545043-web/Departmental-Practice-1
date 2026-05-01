@extends('layouts.app')

@section('content')
    <div class="space-y-8">
        <div class="rounded-3xl border border-slate-200 bg-white p-8 shadow-sm">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-3xl font-semibold text-slate-900">Order #{{ $order->id }}</h1>
                    <p class="text-sm text-slate-500">Details for this rice order.</p>
                </div>
                <div class="flex flex-wrap gap-3">
                    <span class="rounded-3xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700">Status: {{ $order->status }}</span>
                    <span class="rounded-3xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700">Total: ₱{{ number_format($order->total_amount, 2) }}</span>
                </div>
            </div>

            <div class="mt-8 grid gap-6 sm:grid-cols-2">
                <div class="rounded-3xl border border-slate-200 bg-slate-50 p-6">
                    <h2 class="text-sm font-semibold uppercase tracking-wide text-slate-500">Customer</h2>
                    <p class="mt-3 text-lg font-medium text-slate-900">{{ $order->customer->name }}</p>
                    <p class="text-sm text-slate-500">{{ $order->customer->email }}</p>
                </div>
                <div class="rounded-3xl border border-slate-200 bg-slate-50 p-6">
                    <h2 class="text-sm font-semibold uppercase tracking-wide text-slate-500">Ordered At</h2>
                    <p class="mt-3 text-lg font-medium text-slate-900">{{ $order->created_at->format('F j, Y') }}</p>
                </div>
            </div>
        </div>

        <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-slate-700">
                    <tr>
                        <th class="px-6 py-4 font-medium">Rice Item</th>
                        <th class="px-6 py-4 font-medium">Quantity</th>
                        <th class="px-6 py-4 font-medium">Price / kg</th>
                        <th class="px-6 py-4 font-medium">Line Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 bg-white">
                    @foreach($order->riceProducts as $product)
                        <tr>
                            <td class="px-6 py-4 font-medium text-slate-900">{{ $product->name }}</td>
                            <td class="px-6 py-4 text-slate-700">{{ number_format($product->pivot->quantity, 2) }} kg</td>
                            <td class="px-6 py-4 text-slate-700">₱{{ number_format($product->pivot->price_per_kg, 2) }}</td>
                            <td class="px-6 py-4 text-slate-700">₱{{ number_format($product->pivot->line_total, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <a href="{{ route('orders.index') }}" class="rounded-3xl border border-slate-200 px-6 py-3 text-sm text-slate-700 hover:bg-slate-50">Back to Orders</a>
            <a href="{{ route('payments.create') }}" class="rounded-3xl bg-slate-900 px-6 py-3 text-sm font-semibold text-white hover:bg-slate-800">Process Payment</a>
        </div>
    </div>
@endsection
