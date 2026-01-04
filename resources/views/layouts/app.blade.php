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
    <aside class="w-64 bg-white border-r border-gray-200 flex flex-col">
        {{-- Logo / Judul --}}
        <div class="h-16 flex items-center px-6 border-b border-gray-200">
            <div class="flex items-center gap-2">
                <div class="h-8 w-8 rounded-full bg-purple-600 flex items-center justify-center text-white text-lg font-semibold">
                    RB
                </div>
                <span class="text-base font-semibold text-gray-800">
                    Rental Barang
                </span>
            </div>
        </div>

        {{-- Menu --}}
        <nav class="flex-1 px-3 py-4 space-y-1 text-sm">
            <div class="text-xs font-semibold text-gray-400 px-2 mb-1">
                MENU UTAMA
            </div>

            <x-nav-link
                :href="route('dashboard')"
                :active="request()->routeIs('dashboard')"
                class="flex items-center gap-2 px-3 py-2 rounded-lg"
            >
                <span class="inline-flex h-7 w-7 items-center justify-center rounded-lg bg-purple-100 text-purple-600">
                    🏠
                </span>
                <span>Dashboard</span>
            </x-nav-link>

            <x-nav-link
                :href="route('katalog.index')"
                :active="request()->routeIs('katalog.*')"
                class="flex items-center gap-2 px-3 py-2 rounded-lg"
            >
                <span class="inline-flex h-7 w-7 items-center justify-center rounded-lg bg-purple-100 text-purple-600">
                    👗
                </span>
                <span>Katalog</span>
            </x-nav-link>

            <x-nav-link
                :href="route('sewas.index')"
                :active="request()->routeIs('sewas.*')"
                class="flex items-center gap-2 px-3 py-2 rounded-lg"
            >
                <span class="inline-flex h-7 w-7 items-center justify-center rounded-lg bg-purple-100 text-purple-600">
                    📅
                </span>
                <span>Riwayat Sewa</span>
            </x-nav-link>

            @if(auth()->user() && auth()->user()->is_admin)
                <div class="mt-4 text-xs font-semibold text-gray-400 px-2 mb-1">
                    ADMIN
                </div>

                <x-nav-link
                    :href="route('barangs.index')"
                    :active="request()->routeIs('barangs.*')"
                    class="flex items-center gap-2 px-3 py-2 rounded-lg"
                >
                    <span class="inline-flex h-7 w-7 items-center justify-center rounded-lg bg-purple-100 text-purple-600">
                        📦
                    </span>
                    <span>Data Barang</span>
                </x-nav-link>

                <x-nav-link
                    :href="route('admin.sewas.index')"
                    :active="request()->routeIs('admin.sewas.*')"
                    class="flex items-center gap-2 px-3 py-2 rounded-lg"
                >
                    <span class="inline-flex h-7 w-7 items-center justify-center rounded-lg bg-purple-100 text-purple-600">
                        🧾
                    </span>
                    <span>Kelola Transaksi</span>
                </x-nav-link>
            @endif
        </nav>
    </aside>

    {{-- MAIN CONTENT --}}
    <div class="flex-1 flex flex-col">
        {{-- Top bar --}}
        <header class="h-16 bg-white border-b border-gray-200 flex items-center justify-between px-6">
            <h1 class="text-base font-semibold text-gray-800">
                {{ $header ?? 'Dashboard' }}
            </h1>

            {{-- Dropdown profil user (Breeze) dengan icon orang --}}
            <div class="flex items-center">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button
                            class="inline-flex items-center gap-2 px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition"
                        >
                            {{-- Icon orang --}}
                            <span class="text-lg">👤</span>

                            {{-- Nama user --}}
                            <div>{{ Auth::user()->name }}</div>

                            {{-- Panah kecil --}}
                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" viewBox="0 0 20 20">
                                    <path
                                        fill-rule="evenodd"
                                        d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                        clip-rule="evenodd"
                                    />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <!-- Profile -->
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        <!-- Logout -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link
                                :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();"
                            >
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>
        </header>

        <main class="flex-1 p-6">
            {{ $slot }}
        </main>
    </div>
</div>
</body>
</html>
