<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $title ?? config('app.name', 'Rice Shop System') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-slate-50 text-slate-900 font-sans">
        <div class="min-h-screen flex flex-col">
            <header class="bg-slate-900 text-white shadow-sm">
                <div class="container mx-auto px-4 py-4 flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
                    <div class="flex items-center gap-3">
                        <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="text-xl font-semibold tracking-tight">
                            Rice Shop System
                        </a>
                        @auth
                            <span class="text-slate-300 text-sm">Welcome, {{ auth()->user()->name }}</span>
                        @endauth
                    </div>

                    @auth
                        <nav class="flex flex-wrap gap-2 text-sm">
                            <a href="{{ route('dashboard') }}" class="rounded-md bg-slate-700 px-3 py-2 hover:bg-slate-600">Dashboard</a>
                            <a href="{{ route('rice-products.index') }}" class="rounded-md bg-slate-700 px-3 py-2 hover:bg-slate-600">Rice Menu</a>
                            <a href="{{ route('customers.index') }}" class="rounded-md bg-slate-700 px-3 py-2 hover:bg-slate-600">Customers</a>
                            <a href="{{ route('orders.index') }}" class="rounded-md bg-slate-700 px-3 py-2 hover:bg-slate-600">Orders</a>
                            <a href="{{ route('payments.index') }}" class="rounded-md bg-slate-700 px-3 py-2 hover:bg-slate-600">Payments</a>
                            <form method="POST" action="{{ route('logout') }}" class="inline">
                                @csrf
                                <button type="submit" class="rounded-md bg-rose-500 px-3 py-2 hover:bg-rose-400">Logout</button>
                            </form>
                        </nav>
                    @endauth
                </div>
            </header>

            <main class="flex-1 container mx-auto px-4 py-6">
                @include('partials.flash')
                @yield('content')
            </main>

            <footer class="border-t border-slate-200 bg-white text-center py-4 text-sm text-slate-500">
                Rice Shop System &middot; Laravel MVC Assignment
            </footer>
        </div>
    </body>
</html>
