@extends('layouts.app')

@section('content')
    <div class="max-w-5xl">
        <div class="flex flex-col gap-2">
            <h1 class="text-3xl font-semibold text-slate-900">Create Order</h1>
            <p class="text-sm text-slate-500">Select rice items, enter quantities, and save the order.</p>
        </div>

        <form action="{{ route('orders.store') }}" method="POST" class="mt-8 space-y-8 rounded-3xl border border-slate-200 bg-white p-8 shadow-sm">
            @csrf

            <label class="space-y-2">
                <span class="text-sm font-medium text-slate-700">Customer</span>
                <select name="customer_id" class="w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm text-slate-900 focus:border-slate-500 focus:outline-none" required>
                    <option value="">Select customer</option>
                    @foreach($customers as $customer)
                        <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>{{ $customer->name }} — {{ $customer->email }}</option>
                    @endforeach
                </select>
            </label>

            <div class="overflow-hidden rounded-3xl border border-slate-200 bg-slate-50 shadow-sm">
                <div class="px-6 py-5 text-slate-700">
                    <h2 class="text-lg font-semibold">Rice Items</h2>
                    <p class="text-sm text-slate-500">Enter the quantity in kilograms for each rice item you want to include.</p>
                </div>

                <div class="divide-y divide-slate-200 bg-white">
                    @forelse($riceProducts as $product)
                        <div class="grid gap-4 px-6 py-5 sm:grid-cols-[1fr_160px_140px_180px]">
                            <div>
                                <p class="font-medium text-slate-900">{{ $product->name }}</p>
                                <p class="text-sm text-slate-500">{{ $product->description ?? 'No description' }}</p>
                                <p class="mt-2 text-sm text-slate-500">Stock: {{ $product->stock_quantity }} kg</p>
                            </div>

                            <div class="text-slate-700">
                                <span class="block text-sm font-medium">Price / kg</span>
                                <span class="mt-1 block text-lg font-semibold">₱{{ number_format($product->price_per_kg, 2) }}</span>
                            </div>

                            <div class="space-y-2">
                                <label class="text-sm font-medium text-slate-700">Quantity (kg)</label>
                                <input type="number" step="0.1" min="0" name="quantities[{{ $product->id }}]" value="{{ old('quantities.' . $product->id, '') }}" class="w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm text-slate-900 focus:border-slate-500 focus:outline-none">
                            </div>

                            <div class="space-y-2">
                                <label class="text-sm font-medium text-slate-700">Add to order</label>
                                <input type="checkbox" name="products[]" value="{{ $product->id }}" {{ is_array(old('products')) && in_array($product->id, old('products')) ? 'checked' : '' }} class="h-5 w-5 text-slate-900">
                            </div>
                        </div>
                    @empty
                        <div class="px-6 py-10 text-center text-slate-500">No rice products available. Add products first.</div>
                    @endforelse
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <button type="submit" class="rounded-3xl bg-slate-900 px-6 py-3 text-sm font-semibold text-white hover:bg-slate-800">Save Order</button>
                <a href="{{ route('orders.index') }}" class="rounded-3xl border border-slate-200 px-6 py-3 text-sm text-slate-700 hover:bg-slate-50">Cancel</a>
            </div>
        </form>
    </div>
@endsection
