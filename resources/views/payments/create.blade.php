@extends('layouts.app')

@section('content')
    <div class="max-w-3xl">
        <h1 class="text-3xl font-semibold text-slate-900">Record Payment</h1>
        <p class="mt-2 text-sm text-slate-500">Select the order and record the payment transaction.</p>

        <form action="{{ route('payments.store') }}" method="POST" class="mt-8 space-y-6 rounded-3xl border border-slate-200 bg-white p-8 shadow-sm">
            @csrf

            <label class="space-y-2">
                <span class="text-sm font-medium text-slate-700">Order</span>
                <select name="order_id" class="w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm text-slate-900 focus:border-slate-500 focus:outline-none" required>
                    <option value="">Select order</option>
                    @foreach($orders as $order)
                        <option value="{{ $order->id }}" {{ old('order_id') == $order->id ? 'selected' : '' }}>
                            #{{ $order->id }} — {{ $order->customer->name }} ({{ $order->status }})
                        </option>
                    @endforeach
                </select>
            </label>

            <label class="space-y-2">
                <span class="text-sm font-medium text-slate-700">Amount</span>
                <input type="number" step="0.01" name="amount" value="{{ old('amount') }}" class="w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm text-slate-900 focus:border-slate-500 focus:outline-none" required>
            </label>

            <label class="space-y-2">
                <span class="text-sm font-medium text-slate-700">Payment Method</span>
                <input type="text" name="method" value="{{ old('method', 'Cash') }}" class="w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm text-slate-900 focus:border-slate-500 focus:outline-none">
            </label>

            <label class="flex items-center gap-3 text-sm text-slate-700">
                <input type="checkbox" name="paid" value="1" {{ old('paid') ? 'checked' : '' }} class="h-5 w-5 rounded border-slate-300 text-slate-900 focus:ring-slate-500">
                <span>Mark this payment as paid</span>
            </label>

            <div class="flex flex-wrap items-center gap-3">
                <button type="submit" class="rounded-3xl bg-slate-900 px-6 py-3 text-sm font-semibold text-white hover:bg-slate-800">Record Payment</button>
                <a href="{{ route('payments.index') }}" class="rounded-3xl border border-slate-200 px-6 py-3 text-sm text-slate-700 hover:bg-slate-50">Cancel</a>
            </div>
        </form>
    </div>
@endsection
