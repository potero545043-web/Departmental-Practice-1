@extends('layouts.app')

@section('content')
    <div class="max-w-3xl">
        <h1 class="text-3xl font-semibold text-slate-900">Add Rice Product</h1>
        <p class="mt-2 text-sm text-slate-500">Enter rice details so customers can place orders.</p>

        <form action="{{ route('rice-products.store') }}" method="POST" class="mt-8 space-y-6 rounded-3xl border border-slate-200 bg-white p-8 shadow-sm">
            @csrf

            <div class="grid gap-6 sm:grid-cols-2">
                <label class="space-y-2">
                    <span class="text-sm font-medium text-slate-700">Rice Name</span>
                    <input type="text" name="name" value="{{ old('name') }}" class="w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm text-slate-900 focus:border-slate-500 focus:outline-none" required>
                </label>

                <label class="space-y-2">
                    <span class="text-sm font-medium text-slate-700">Price per kg</span>
                    <input type="number" step="0.01" name="price_per_kg" value="{{ old('price_per_kg') }}" class="w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm text-slate-900 focus:border-slate-500 focus:outline-none" required>
                </label>
            </div>

            <div class="grid gap-6 sm:grid-cols-2">
                <label class="space-y-2">
                    <span class="text-sm font-medium text-slate-700">Stock Quantity (kg)</span>
                    <input type="number" name="stock_quantity" value="{{ old('stock_quantity') }}" class="w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm text-slate-900 focus:border-slate-500 focus:outline-none" required>
                </label>

                <label class="space-y-2">
                    <span class="text-sm font-medium text-slate-700">Description</span>
                    <input type="text" name="description" value="{{ old('description') }}" class="w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm text-slate-900 focus:border-slate-500 focus:outline-none">
                </label>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <button type="submit" class="rounded-3xl bg-slate-900 px-6 py-3 text-sm font-semibold text-white hover:bg-slate-800">Save Rice Product</button>
                <a href="{{ route('rice-products.index') }}" class="rounded-3xl border border-slate-200 px-6 py-3 text-sm text-slate-700 hover:bg-slate-50">Cancel</a>
            </div>
        </form>
    </div>
@endsection
