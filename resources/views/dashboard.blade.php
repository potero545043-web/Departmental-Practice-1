@extends('layouts.app')

@section('content')
    <div class="space-y-6">
        <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <h1 class="text-3xl font-semibold text-slate-900">Dashboard</h1>
            <p class="mt-2 text-sm text-slate-500">Track rice products, customers, orders, and payments in one system.</p>
        </div>

        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Rice Products</p>
                <p class="mt-4 text-4xl font-semibold text-slate-900">{{ $riceProducts }}</p>
            </div>
            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Customers</p>
                <p class="mt-4 text-4xl font-semibold text-slate-900">{{ $customers }}</p>
            </div>
            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Orders</p>
                <p class="mt-4 text-4xl font-semibold text-slate-900">{{ $orders }}</p>
            </div>
            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Payments</p>
                <p class="mt-4 text-4xl font-semibold text-slate-900">{{ $payments }}</p>
            </div>
        </div>

        <div class="grid gap-4 lg:grid-cols-4">
            <a href="{{ route('rice-products.index') }}" class="rounded-3xl border border-slate-200 bg-slate-900 px-6 py-8 text-white shadow-sm transition hover:bg-slate-800">Rice Products</a>
            <a href="{{ route('customers.index') }}" class="rounded-3xl border border-slate-200 bg-slate-900 px-6 py-8 text-white shadow-sm transition hover:bg-slate-800">Customers</a>
            <a href="{{ route('orders.index') }}" class="rounded-3xl border border-slate-200 bg-slate-900 px-6 py-8 text-white shadow-sm transition hover:bg-slate-800">Orders</a>
            <a href="{{ route('payments.index') }}" class="rounded-3xl border border-slate-200 bg-slate-900 px-6 py-8 text-white shadow-sm transition hover:bg-slate-800">Payments</a>
        </div>
    </div>
@endsection
