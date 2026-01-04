<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Katalog Barang') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow sm:rounded-lg p-6">
                {{-- Pesan sukses / error --}}
                @if (session('success'))
                    <div class="mb-4 text-sm text-green-600">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-4 text-sm text-red-600">
                        <ul class="list-disc ms-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <h3 class="text-lg font-medium mb-4">Daftar Barang</h3>

                <table class="min-w-full border text-sm">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="border px-3 py-2">#</th>
                            <th class="border px-3 py-2">Nama</th>
                            <th class="border px-3 py-2">Kategori</th>
                            <th class="border px-3 py-2">Stok</th>
                            <th class="border px-3 py-2">Keterangan</th>
                            <th class="border px-3 py-2">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($barangs as $barang)
                            <tr>
                                <td class="border px-3 py-2">{{ $loop->iteration }}</td>
                                <td class="border px-3 py-2">{{ $barang->nama }}</td>
                                <td class="border px-3 py-2">{{ $barang->kategori }}</td>
                                <td class="border px-3 py-2">{{ $barang->stok }}</td>
                                <td class="border px-3 py-2">{{ $barang->keterangan }}</td>
                                <td class="border px-3 py-2">
                                    @if($barang->stok > 0)
                                        <form action="{{ route('sewas.store', $barang) }}" method="POST" class="space-y-1">
                                            @csrf
                                            <div class="flex flex-wrap gap-1">
                                                <input
                                                    type="number"
                                                    name="jumlah"
                                                    min="1"
                                                    max="{{ $barang->stok }}"
                                                    class="border rounded px-2 py-1 w-20"
                                                    placeholder="Jml"
                                                    value="{{ old('jumlah') }}"
                                                    required
                                                >
                                                @error('jumlah')
                                                    <div class="text-xs text-red-600 mt-1">
                                                        {{ $message }}
                                                    </div>
                                                @enderror

                                                <input
                                                    type="date"
                                                    name="tanggal_pinjam"
                                                    class="border rounded px-2 py-1"
                                                    value="{{ old('tanggal_pinjam') }}"
                                                    required
                                                >
                                                <input
                                                    type="date"
                                                    name="tanggal_kembali"
                                                    class="border rounded px-2 py-1"
                                                    value="{{ old('tanggal_kembali') }}"
                                                    required
                                                >
                                            </div>
                                            <button
                                                type="submit"
                                                class="mt-1 bg-green-600 text-white px-3 py-1 text-xs rounded hover:bg-green-700"
                                            >
                                                Sewa
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-xs text-red-600">Stok habis</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="border px-3 py-4 text-center">
                                    Belum ada data barang.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
