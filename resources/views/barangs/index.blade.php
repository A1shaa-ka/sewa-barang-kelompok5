<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Data Barang') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Pesan sukses --}}
            @if (session('success'))
                <div class="bg-green-100 text-green-800 px-4 py-2 rounded">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Form tambah barang --}}
            <div class="bg-white shadow sm:rounded-lg p-6">
                <h3 class="text-lg font-medium mb-4">Tambah Barang</h3>

                <form action="{{ route('barangs.store') }}" method="POST" class="space-y-4">
                    @csrf

                    <div>
                        <label class="block text-sm font-medium">Nama</label>
                        <input type="text" name="nama" class="border rounded w-full px-3 py-2"
                               value="{{ old('nama') }}">
                        @error('nama')
                            <div class="text-red-600 text-sm">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium">Kategori</label>
                        <input type="text" name="kategori" class="border rounded w-full px-3 py-2"
                               value="{{ old('kategori') }}">
                    </div>

                    <div>
                        <label class="block text-sm font-medium">Stok</label>
                        <input type="number" name="stok" class="border rounded w-full px-3 py-2"
                               value="{{ old('stok') }}">
                        @error('stok')
                            <div class="text-red-600 text-sm">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium">Keterangan</label>
                        <textarea name="keterangan" class="border rounded w-full px-3 py-2">{{ old('keterangan') }}</textarea>
                    </div>

                    <button type="submit"
                            class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                        Simpan
                    </button>
                </form>
            </div>

            {{-- Tabel daftar barang --}}
            <div class="bg-white shadow sm:rounded-lg p-6">
                <h3 class="text-lg font-medium mb-4">Daftar Barang</h3>

                <table class="min-w-full border">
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
                                    <div class="flex items-center gap-2">
                                        {{-- Tombol Edit --}}
                                        <a href="{{ route('barangs.edit', $barang) }}"
                                           class="inline-flex items-center px-2 py-1 text-xs rounded bg-blue-600 text-white hover:bg-blue-700">
                                            Edit
                                        </a>

                                        {{-- Tombol Hapus --}}
                                        <form action="{{ route('barangs.destroy', $barang) }}" method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus barang ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="inline-flex items-center px-2 py-1 text-xs rounded bg-red-600 text-white hover:bg-red-700">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="border px-3 py-2 text-center">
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
