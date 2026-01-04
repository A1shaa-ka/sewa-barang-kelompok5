<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Riwayat Sewa Saya') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <h3 class="text-lg font-medium mb-4">Daftar Barang yang Saya Sewa</h3>

                @if($sewas->isEmpty())
                    <div class="text-center py-10 bg-gray-50 rounded border border-dashed border-gray-300">
                        <p class="text-gray-500">Belum ada riwayat sewa.</p>
                        <a href="{{ route('katalog.index') }}" class="text-blue-600 hover:underline mt-2 inline-block text-sm">
                            Yuk sewa barang sekarang! &rarr;
                        </a>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full border text-sm">
                            <thead>
                                <tr class="bg-gray-100">
                                    <th class="border px-4 py-3 text-left">#</th>
                                    <th class="border px-4 py-3 text-left">Barang</th>
                                    <th class="border px-4 py-3 text-center">Jumlah</th>
                                    <th class="border px-4 py-3 text-center">Tanggal Pinjam</th>
                                    <th class="border px-4 py-3 text-center">Tanggal Kembali</th>
                                    <th class="border px-4 py-3 text-center">Status</th>
                                    {{-- melihat kolom denda untuk user --}}
                                    <th class="border px-4 py-3 text-right bg-red-50 text-red-800 font-bold">Denda</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($sewas as $sewa)
                                    @php
                
                                        $statusClass = 'bg-gray-100 text-gray-800';
                                        if($sewa->status == 'pending')   $statusClass = 'bg-yellow-100 text-yellow-800';
                                        if($sewa->status == 'dipinjam')  $statusClass = 'bg-blue-100 text-blue-800';
                                        if($sewa->status == 'selesai')   $statusClass = 'bg-green-100 text-green-800';
                                        if($sewa->status == 'terlambat') $statusClass = 'bg-red-100 text-red-800';
                                    @endphp

                                    <tr class="hover:bg-gray-50 transition">
                                        <td class="border px-4 py-3 text-center">{{ $loop->iteration }}</td>
                                        
                                        <td class="border px-4 py-3 font-medium text-gray-700">
                                            {{ $sewa->barang->nama_barang ?? $sewa->barang->nama ?? '-' }}
                                        </td>

                                        <td class="border px-4 py-3 text-center">
                                            {{ $sewa->jumlah ?? 1 }}
                                        </td>
                                        
                                        <td class="border px-4 py-3 text-center">
                                            {{ \Carbon\Carbon::parse($sewa->tanggal_pinjam)->format('d M Y') }}
                                        </td>
                                        
                                        <td class="border px-4 py-3 text-center font-medium">
                                            {{ \Carbon\Carbon::parse($sewa->tanggal_kembali)->format('d M Y') }}
                                        </td>
                                        
                                        <td class="border px-4 py-3 text-center">
                                            <span class="px-3 py-1 rounded-full text-xs font-bold {{ $statusClass }}">
                                                {{ ucfirst($sewa->status) }}
                                            </span>
                                        </td>

                                        {{-- menampilkan denda --}}
                                        <td class="border px-4 py-3 text-right font-mono bg-red-50/30">
                                            @if($sewa->denda > 0)
                                                <div class="flex flex-col items-end">
                                                    <span class="text-red-600 font-bold text-base">
                                                        Rp {{ number_format($sewa->denda, 0, ',', '.') }}
                                                    </span>
                                                    <span class="text-[10px] text-red-400 italic">
                                                        *Harap dibayar
                                                    </span>
                                                </div>
                                            @else
                                                <span class="text-gray-300">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>