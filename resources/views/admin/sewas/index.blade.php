<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Kelola Sewa (Admin)') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if (session('success'))
                <div class="bg-green-100 text-green-800 px-4 py-2 mb-4 rounded border border-green-200">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white shadow sm:rounded-lg p-6">
                <h3 class="text-lg font-medium mb-1">Daftar Sewa</h3>
                <p class="text-xs text-gray-500 mb-4">
                    Total data sewa: {{ $sewas->count() }}
                </p>

                <div class="overflow-x-auto">
                    <table class="min-w-full border text-sm">
                        <thead>
                            <tr class="bg-gray-100">
                                <th class="border px-3 py-2 text-left">#</th>
                                <th class="border px-3 py-2 text-left">User</th>
                                <th class="border px-3 py-2 text-left">Barang</th>
                                <th class="border px-3 py-2 text-center">Info Waktu</th>
                                <th class="border px-3 py-2 text-center">Status</th>
                                <th class="border px-3 py-2 text-right">Denda</th>
                                <th class="border px-3 py-2 text-center" style="min-width: 200px;">Aksi (Update & Hapus)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($sewas as $sewa)
                                @php
                                    // Logika warna status
                                    $status = $sewa->status;
                                    $badge = 'bg-gray-100 text-gray-800';
                                    
                                    if($status == 'pending')   $badge = 'bg-yellow-100 text-yellow-800';
                                    if($status == 'dipinjam')  $badge = 'bg-blue-100 text-blue-800';
                                    if($status == 'selesai')   $badge = 'bg-green-100 text-green-800';
                                    if($status == 'terlambat') $badge = 'bg-red-100 text-red-800';
                                @endphp

                                <tr class="hover:bg-gray-50 align-top">
                                    <td class="border px-3 py-2">{{ $loop->iteration }}</td>
                                    
                                    <td class="border px-3 py-2">
                                        <div class="font-medium">{{ $sewa->user->name ?? '-' }}</div>
                                        <div class="text-xs text-gray-500">ID: {{ $sewa->user->id ?? '-' }}</div>
                                    </td>

                                    <td class="border px-3 py-2">
                                        {{ $sewa->barang->nama_barang ?? $sewa->barang->nama ?? '-' }}
                                    </td>

                                    <td class="border px-3 py-2 text-center text-xs">
                                        <div class="text-gray-500">Pinjam: <span class="text-black">{{ \Carbon\Carbon::parse($sewa->tanggal_pinjam)->format('d/m/y') }}</span></div>
                                        <div class="text-gray-500">Balik: <span class="font-bold text-black">{{ \Carbon\Carbon::parse($sewa->tanggal_kembali)->format('d/m/y') }}</span></div>
                                    </td>

                                    <td class="border px-3 py-2 text-center">
                                        <span class="inline-flex items-center px-2 py-1 rounded text-xs font-semibold {{ $badge }}">
                                            {{ ucfirst($status) }}
                                        </span>
                                    </td>
                                    
                                    <td class="border px-3 py-2 text-right">
                                        @if($sewa->denda > 0)
                                            <span class="text-red-600 font-bold">Rp {{ number_format($sewa->denda, 0, ',', '.') }}</span>
                                        @else
                                            <span class="text-gray-400">-</span>
                                        @endif
                                    </td>

                                    <td class="border px-3 py-2">
                                        <div class="flex flex-col gap-3">
                                            
                                            {{-- FORM UPDATE STATUS & DENDA --}}
                                            <form action="{{ route('admin.sewas.update', $sewa->id) }}" method="POST" class="flex flex-col gap-2">
                                                @csrf
                                                @method('PATCH')

                                                {{-- PILIHAN STATUS --}}
                                                <select name="status" class="border border-gray-300 rounded px-2 py-1 text-xs w-full">
                                                    <option value="pending"   {{ $sewa->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                                    <option value="dipinjam"  {{ $sewa->status == 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                                                    <option value="selesai"   {{ $sewa->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                                    <option value="terlambat" {{ $sewa->status == 'terlambat' ? 'selected' : '' }}>Terlambat</option>
                                                </select>

                                                {{-- PILIHAN DENDA MANUAL --}}
                                                <select name="denda" class="border border-red-300 text-red-700 rounded px-2 py-1 text-xs w-full bg-red-50">
                                                    <option value="0" class="text-green-600 font-bold">- Bebas Denda -</option>
                                                    
                                                    @php $tarif = 500; @endphp
                                                    @for($hari = 1; $hari <= 60; $hari++)
                                                        @php 
                                                            $nilaiDenda = $hari * $tarif;
                                                            $isSelected = ($sewa->denda == $nilaiDenda) ? 'selected' : '';
                                                        @endphp
                                                        <option value="{{ $nilaiDenda }}" {{ $isSelected }}>
                                                            Telat {{ $hari }} Hr (Rp {{ number_format($nilaiDenda) }})
                                                        </option>
                                                    @endfor
                                                </select>

                                                <button type="submit" class="bg-blue-600 text-white px-3 py-1 text-xs rounded hover:bg-blue-700 w-full">
                                                    Update Data
                                                </button>
                                            </form>

                                            {{-- FORM HAPUS DATA (BARU) --}}
                                            <form action="{{ route('admin.sewas.destroy', $sewa->id) }}" method="POST" onsubmit="return confirm('Yakin ingin MENGHAPUS data ini? Data yang dihapus tidak bisa dikembalikan.');">
                                                @csrf
                                                @method('DELETE')
                                                
                                                <button type="submit" class="bg-white border border-red-300 text-red-600 px-3 py-1 text-xs rounded hover:bg-red-600 hover:text-white transition w-full">
                                                    🗑 Hapus Data
                                                </button>
                                            </form>

                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="border px-3 py-2 text-center text-gray-500">
                                        Belum ada data sewa.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>