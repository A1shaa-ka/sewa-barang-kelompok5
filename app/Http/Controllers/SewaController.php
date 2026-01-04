<?php

namespace App\Http\Controllers;

use App\Models\Sewa;
use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class SewaController extends Controller
{
    // menyimpan data sewa
    public function store(Request $request, $id)
    {
        $request->validate([
            'jumlah'          => 'required|integer|min:1',
            'tanggal_pinjam'  => 'required|date',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
        ]);

        $barang = Barang::findOrFail($id);

        // untuk mengecek apakah stok cukup
        if ($request->jumlah > $barang->stok) {
            return back()->with('error', 'Yah, stok barang tidak cukup!');
        }

        // menyimpan transaksi sewa
        Sewa::create([
            'user_id'         => Auth::id(),
            'barang_id'       => $barang->id,
            'jumlah'          => $request->jumlah,
            'tanggal_pinjam'  => $request->tanggal_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali,
            'status'          => 'pending',
            'denda'           => 0,
        ]);

        // mengurangi stok barang agar orang lain tidak meminjam barang yg sama
        $barang->decrement('stok', $request->jumlah);

        return back()->with('success', 'Permintaan sewa dikirim! Stok barang telah diamankan untukmu.');
    }

    // update status
    public function update(Request $request, $id)
    {
        $sewa = Sewa::findOrFail($id);

        $request->validate([
            'status' => 'required|in:pending,disetujui,dipinjam,selesai,ditolak,terlambat',
            'denda'  => 'nullable|numeric|min:0',
        ]);

        $statusLama = $sewa->status;
        $statusBaru = $request->status;
        $dendaBaru  = $request->denda;

        // logika hitung denda otomatis
        if ($dendaBaru == null && $statusBaru != 'selesai' && $statusBaru != 'ditolak') {
            $tanggalKembali = Carbon::parse($sewa->tanggal_kembali);
            $hariIni        = Carbon::now();

            if ($hariIni->gt($tanggalKembali)) {
                $telatHari  = $hariIni->diffInDays($tanggalKembali);
                $tarifDenda = 1000; 
                $dendaBaru  = $telatHari * $tarifDenda;
                $statusBaru = 'terlambat';
            } else {
                $dendaBaru = 0;
            }
        }

        // mengembalikan stok jika status selesai/ditolak
        if (($statusBaru == 'selesai' || $statusBaru == 'ditolak') && $statusLama != 'selesai' && $statusLama != 'ditolak') {
            $sewa->barang->increment('stok', $sewa->jumlah);
        }

        // Simpan Perubahan
        $sewa->update([
            'status' => $statusBaru,
            'denda'  => $dendaBaru,
        ]);

        return back()->with('success', 'Status berhasil diperbarui!');
    }

    // hapus data
    public function destroy($id)
    {
        $sewa = Sewa::findOrFail($id);

        // jika statusnya masih 'pending', 'disetujui', 'dipinjam', atau 'terlambat' berarti barang masih dipegang user (atau di-booking), jadi stok harus dikembalikan dulu
        if (!in_array($sewa->status, ['selesai', 'ditolak'])) {
            $sewa->barang->increment('stok', $sewa->jumlah);
        }

        $sewa->delete();

        return back()->with('success', 'Data sewa dihapus dan stok barang dikembalikan!');
    }
}