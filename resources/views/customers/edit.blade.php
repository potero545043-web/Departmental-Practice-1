@extends('layouts.app')

@section('content')
    <div class="max-w-3xl">
        <h1 class="text-3xl font-semibold text-slate-900">Edit Customer</h1>
        <p class="mt-2 text-sm text-slate-500">Update the customer information.</p>

        <form action="{{ route('customers.update', $customer) }}" method="POST" class="mt-8 space-y-6 rounded-3xl border border-slate-200 bg-white p-8 shadow-sm">
            @csrf
            @method('PUT')

            <label class="space-y-2">
                <span class="text-sm font-medium text-slate-700">Customer Name</span>
                <input type="text" name="name" value="{{ old('name', $customer->name) }}" class="w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm text-slate-900 focus:border-slate-500 focus:outline-none" required>
            </label>

            <label class="space-y-2">
                <span class="text-sm font-medium text-slate-700">Email</span>
                <input type="email" name="email" value="{{ old('email', $customer->email) }}" class="w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm text-slate-900 focus:border-slate-500 focus:outline-none" required>
            </label>

            <label class="space-y-2">
                <span class="text-sm font-medium text-slate-700">Phone</span>
                <input type="text" name="phone" value="{{ old('phone', $customer->phone) }}" class="w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm text-slate-900 focus:border-slate-500 focus:outline-none">
            </label>

            <div class="flex flex-wrap items-center gap-3">
                <button type="submit" class="rounded-3xl bg-slate-900 px-6 py-3 text-sm font-semibold text-white hover:bg-slate-800">Update Customer</button>
                <a href="{{ route('customers.index') }}" class="rounded-3xl border border-slate-200 px-6 py-3 text-sm text-slate-700 hover:bg-slate-50">Cancel</a>
            </div>
        </form>
    </div>
@endsection
