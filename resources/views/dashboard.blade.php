<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-3xl text-gray-900 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            
            <div class="mb-6 rounded-3xl bg-gradient-to-r from-sky-500 to-teal-400 text-white overflow-hidden">
                <div class="px-6 py-6 sm:px-10 sm:py-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <p class="text-sm font-semibold uppercase tracking-wide opacity-80">
                            {{ $user->is_admin ? 'Welcome, Admin!' : 'Welcome, Customer!' }}
                        </p>
                        <h1 class="mt-2 text-2xl sm:text-3xl font-bold">
                            Temukan penyewaan terbaikmu di sini.
                        </h1>
                        <p class="mt-2 text-sm sm:text-base opacity-90">
                            Sewa barang yang kamu inginkan dengan mudah, kapan saja dan di mana saja.
                        </p>
                    </div>
                    <div class="flex-shrink-0">
                        <div class="rounded-2xl bg-white/15 px-5 py-4 flex flex-col items-center gap-2 text-sm">
                            <div class="flex gap-3 text-3xl">
                                <span>📷</span>
                                <span>🧳</span>
                                <span>🧰</span>
                            </div>
                            <p class="text-xs text-white/90 text-center">
                                Semua kebutuhan sewa <br>
                                dalam satu tempat.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            @if ($user->is_admin)
                {{-- Dashboard untuk admin --}}
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                    {{-- Total Barang --}}
                    <div class="bg-white rounded-2xl shadow-sm px-6 py-5 flex flex-col justify-between">
                        <div>
                            <p class="text-sm text-gray-500">Total Barang</p>
                            <p class="mt-3 text-3xl font-semibold text-gray-900">
                                {{ $totalBarang }}
                            </p>
                        </div>
                        <p class="mt-2 text-xs text-gray-400">
                            Semua barang yang terdaftar.
                        </p>
                    </div>

                    {{-- Total Pengguna --}}
                    <div class="bg-white rounded-2xl shadow-sm px-6 py-5 flex flex-col justify-between">
                        <div>
                            <p class="text-sm text-gray-500">Total Pengguna</p>
                            <p class="mt-3 text-3xl font-semibold text-gray-900">
                                {{ $totalPengguna }}
                            </p>
                        </div>
                        <p class="mt-2 text-xs text-gray-400">
                            User yang bisa mengajukan sewa.
                        </p>
                    </div>

                    {{-- Penyewaan Aktif --}}
                    <div class="bg-white rounded-2xl shadow-sm px-6 py-5 flex flex-col justify-between">
                        <div>
                            <p class="text-sm text-gray-500">Penyewaan Aktif</p>
                            <p class="mt-3 text-3xl font-semibold text-gray-900">
                                {{ $sewaAktif }}
                            </p>
                        </div>
                        <p class="mt-2 text-xs text-gray-400">
                            Sedang berstatus dipinjam.
                        </p>
                    </div>

                    {{-- Total Permintaan Sewa --}}
                    <div class="bg-white rounded-2xl shadow-sm px-6 py-5 flex flex-col justify-between">
                        <div>
                            <p class="text-sm text-gray-500">Total Permintaan Sewa</p>
                            <p class="mt-3 text-3xl font-semibold text-gray-900">
                                {{ $totalSewa }}
                            </p>
                        </div>
                        <p class="mt-2 text-xs text-gray-400">
                            Dari semua pengguna.
                        </p>
                    </div>
                </div>

                {{-- Daftar Barang Hampir Habis --}}
                <div class="mt-8 bg-white rounded-2xl shadow-sm px-6 py-5">
                    <h3 class="text-sm font-semibold text-gray-800 mb-3">
                        Barang Hampir Habis/Barang Habis
                    </h3>

                    <ul class="divide-y text-sm">
                        @forelse($barangHampirHabis as $barang)
                            <li class="py-2 flex justify-between items-center">
                                <div>
                                    <p class="font-medium text-gray-800">{{ $barang->nama }}</p>
                                    <p class="text-xs text-gray-500">
                                        Kategori: {{ $barang->kategori }}
                                    </p>
                                </div>
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">
                                    {{ $barang->stok }} stok
                                </span>
                            </li>
                        @empty
                            <li class="py-3 text-center text-gray-400">
                                Tidak ada barang dengan stok rendah.
                            </li>
                        @endforelse
                    </ul>
                </div>
            @else
                {{-- Dashboard untuk user --}}
                <div class="grid grid-cols-1 gap-6">
                    <div class="bg-white rounded-2xl shadow-sm px-6 py-5">
                        <p class="text-sm text-gray-500">Total Sewa Saya</p>
                        <p class="mt-3 text-3xl font-semibold text-gray-900">
                            {{ auth()->user()->sewas()->count() }}
                        </p>
                        <p class="mt-2 text-xs text-gray-400">
                            Termasuk yang selesai dan sedang berjalan.
                        </p>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
