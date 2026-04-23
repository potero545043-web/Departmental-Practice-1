@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-2xl rounded-3xl border border-slate-200 bg-white p-8 shadow-sm">
        <h1 class="text-2xl font-semibold text-slate-900">Add New Member</h1>
        <p class="mt-2 text-sm text-slate-500">Create a new library member profile for borrowing.</p>

        <form action="{{ route('members.store') }}" method="POST" class="mt-8 space-y-5">
            @csrf
            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700" for="name">Name</label>
                <input id="name" name="name" value="{{ old('name') }}" required class="w-full rounded-2xl border border-slate-300 px-4 py-3 text-sm text-slate-900 focus:border-slate-500 focus:outline-none" />
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700" for="email">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required class="w-full rounded-2xl border border-slate-300 px-4 py-3 text-sm text-slate-900 focus:border-slate-500 focus:outline-none" />
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700" for="phone">Phone</label>
                <input id="phone" name="phone" value="{{ old('phone') }}" class="w-full rounded-2xl border border-slate-300 px-4 py-3 text-sm text-slate-900 focus:border-slate-500 focus:outline-none" />
            </div>

            <div class="flex flex-wrap gap-3 pt-2">
                <a href="{{ route('members.index') }}" class="rounded-xl border border-slate-200 px-5 py-3 text-sm text-slate-700 hover:bg-slate-50">Cancel</a>
                <button type="submit" class="rounded-xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white hover:bg-slate-800">Save Member</button>
            </div>
        </form>
    </div>
@endsection
