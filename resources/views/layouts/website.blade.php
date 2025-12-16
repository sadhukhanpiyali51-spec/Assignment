<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>{{ config('app.name') }} — Blog</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 text-gray-800 antialiased">
    <!-- HEADER -->
    <header class="bg-white shadow">
        <div class="max-w-7xl mx-auto px-6 py-4 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <a href="{{ route('home') }}" class="text-2xl font-bold">
                    {{ config('app.name') }}
                </a>

                <nav class="hidden sm:flex gap-4 text-sm">
                    <a href="{{ route('home') }}" class="hover:text-blue-600">Home</a>
                </nav>
            </div>

            <!-- Search form -->
            <div class="w-full sm:w-auto">
                <form action="{{ route('posts.index') }}" method="GET" class="flex">
                    <input
                        name="q"
                        value="{{ request('q') }}"
                        type="search"
                        placeholder="Search posts..."
                        class="w-full sm:w-72 px-3 py-2 border rounded-l-md focus:outline-none focus:ring"
                    />
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-r-md">Search</button>
                </form>
            </div>

            <!-- Auth links -->
            <div class="flex items-center gap-3">
                @auth
                    <a href="{{ route('dashboard') }}" class="text-sm hover:text-blue-600">Dashboard</a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button class="text-sm hover:text-blue-600">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-sm hover:text-blue-600">Login</a>
                    <a href="{{ route('register') }}" class="text-sm hover:text-blue-600">Register</a>
                @endauth
            </div>
        </div>
    </header>

    <!-- MAIN (two-columns) -->
    <main class="max-w-7xl mx-auto px-6 py-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Main content (span 2 on large screens) -->
            <div class="lg:col-span-2">
                @yield('content')
            </div>

            <!-- Sidebar -->
            <aside class="space-y-6">
                @include('partials.sidebar')
            </aside>
        </div>
    </main>

    <!-- FOOTER -->
    <footer class="mt-8 py-6 bg-white border-t text-center text-sm text-gray-500">
        © {{ date('Y') }} {{ config('app.name') }}. All Rights Reserved.
    </footer>
</body>
</html>
