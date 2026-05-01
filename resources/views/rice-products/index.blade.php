@extends('layouts.app')

@section('content')
    <div class="flex flex-col gap-6">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-3xl font-semibold text-slate-900">Rice Menu</h1>
                <p class="text-sm text-slate-500">Manage rice items, prices, stock, and descriptions.</p>
            </div>
            <a href="{{ route('rice-products.create') }}" class="inline-flex items-center justify-center rounded-xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white transition hover:bg-slate-800">Add Rice Product</a>
        </div>

        <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-slate-700">
                    <tr>
                        <th class="px-6 py-4 font-medium">Name</th>
                        <th class="px-6 py-4 font-medium">Price / kg</th>
                        <th class="px-6 py-4 font-medium">Stock</th>
                        <th class="px-6 py-4 font-medium">Description</th>
                        <th class="px-6 py-4 font-medium">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 bg-white">
                    @forelse($riceProducts as $product)
                        <tr>
                            <td class="px-6 py-4 font-medium text-slate-900">{{ $product->name }}</td>
                            <td class="px-6 py-4 text-slate-700">₱{{ number_format($product->price_per_kg, 2) }}</td>
                            <td class="px-6 py-4 text-slate-700">{{ $product->stock_quantity }} kg</td>
                            <td class="px-6 py-4 text-slate-600">{{ $product->description ?? '—' }}</td>
                            <td class="px-6 py-4">
                                <a href="{{ route('rice-products.edit', $product) }}" class="mr-2 inline-flex rounded-xl border border-slate-200 bg-slate-100 px-3 py-2 text-slate-700 hover:bg-slate-200">Edit</a>
                                <form action="{{ route('rice-products.destroy', $product) }}" method="POST" class="inline-block" onsubmit="return confirm('Delete this rice product?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded-xl border border-rose-200 bg-rose-50 px-3 py-2 text-rose-700 hover:bg-rose-100">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-slate-500">No rice products available yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
