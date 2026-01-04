<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Barang') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow sm:rounded-lg p-6">
                @if ($errors->any())
                    <div class="mb-4 text-sm text-red-600">
                        <ul class="list-disc ms-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('barangs.update', $barang) }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nama</label>
                        <input type="text" name="nama"
                               class="mt-1 block w-full border rounded px-3 py-2"
                               value="{{ old('nama', $barang->nama) }}" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Kategori</label>
                        <input type="text" name="kategori"
                               class="mt-1 block w-full border rounded px-3 py-2"
                               value="{{ old('kategori', $barang->kategori) }}" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Stok</label>
                        <input type="number" name="stok" min="0"
                               class="mt-1 block w-full border rounded px-3 py-2"
                               value="{{ old('stok', $barang->stok) }}" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Keterangan</label>
                        <textarea name="keterangan" rows="3"
                                  class="mt-1 block w-full border rounded px-3 py-2">{{ old('keterangan', $barang->keterangan) }}</textarea>
                    </div>

                    <div class="flex items-center gap-2">
                        <button type="submit"
                                class="bg-green-600 text-white px-4 py-2 text-sm rounded hover:bg-green-700">
                            Simpan
                        </button>
                        <a href="{{ route('barangs.index') }}"
                           class="text-sm text-gray-600 hover:underline">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
