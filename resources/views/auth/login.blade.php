@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-md rounded-3xl border border-slate-200 bg-white p-8 shadow-lg">
        <h1 class="mb-4 text-2xl font-semibold text-slate-900">Administrator Login</h1>
        <p class="mb-6 text-sm text-slate-500">Please sign in with your email and password to access the library dashboard.</p>

        <form method="POST" action="{{ route('login.post') }}" class="space-y-4">
            @csrf
            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700" for="email">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm text-slate-900 focus:border-slate-500 focus:outline-none" />
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700" for="password">Password</label>
                <input id="password" name="password" type="password" required class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm text-slate-900 focus:border-slate-500 focus:outline-none" />
            </div>

            <button type="submit" class="w-full rounded-xl bg-slate-900 px-4 py-3 text-sm font-semibold text-white hover:bg-slate-700">Log In</button>
        </form>

        <p class="mt-6 text-center text-sm text-slate-500">
            Need an account? <a href="{{ route('register') }}" class="font-semibold text-slate-900 hover:text-slate-700">Register here</a>.
        </p>
    </div>
@endsection
