<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Laravel') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-100">
<div class="min-h-screen flex">

    {{-- SIDEBAR --}}
    <aside class="w-64 bg-white border-r flex flex-col">
        <div class="h-16 flex items-center px-6 border-b">
            <span class="text-lg font-semibold text-purple-600">
                Cosplay Rental
            </span>
        </div>

        <nav class="flex-1 px-3 py-4 space-y-1">
            <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Dashboard') }}
            </x-nav-link>

            <x-nav-link :href="route('katalog.index')" :active="request()->routeIs('katalog.index')">
                {{ __('Katalog') }}
            </x-nav-link>

            <x-nav-link :href="route('sewas.index')" :active="request()->routeIs('sewas.index')">
                {{ __('Riwayat Sewa') }}
            </x-nav-link>

            @if(auth()->user()->is_admin)
                <div class="mt-4 text-xs font-semibold text-gray-400 px-2">
                    Admin
                </div>
                <x-nav-link :href="route('barangs.index')" :active="request()->routeIs('barangs.index')">
                    {{ __('Barang (Admin)') }}
                </x-nav-link>
                <x-nav-link :href="route('admin.sewas.index')" :active="request()->routeIs('admin.sewas.index')">
                    {{ __('Kelola Sewa') }}
                </x-nav-link>
            @endif
        </nav>

        <div class="border-t px-3 py-3">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="w-full text-left text-sm text-gray-600 hover:text-gray-800">
                    Log Out
                </button>
            </form>
        </div>
    </aside>

    {{-- MAIN CONTENT --}}
    <div class="flex-1 flex flex-col">
        {{-- Top bar --}}
        <header class="h-16 bg-white border-b flex items-center justify-end px-6">
            <div class="text-sm text-gray-600">
                {{ Auth::user()->name }}
            </div>
        </header>

        <main class="flex-1">
            {{ $slot }}
        </main>
    </div>
</div>
</body>
</html>
