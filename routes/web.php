<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\SewaController;
use Illuminate\Support\Facades\Route;
use App\Models\Sewa;
use App\Models\Barang;
use App\Models\User;

Route::get('/', function () {
    return view('welcome');
});

// dashboard
Route::get('/dashboard', function () {
    $user          = auth()->user();
    $totalBarang   = Barang::count();
    $totalPengguna = User::count();
    $totalSewa     = Sewa::count();
    $sewaAktif     = Sewa::where('status', 'dipinjam')->count();

    // barang hampir habis
    $barangHampirHabis = Barang::where('stok', '<', 5)
        ->orderBy('stok')
        ->take(5)
        ->get();

    return view('dashboard', compact(
        'user', 'totalBarang', 'totalPengguna', 'totalSewa', 'sewaAktif', 'barangHampirHabis'
    ));
})->middleware(['auth', 'verified'])->name('dashboard');

// route user
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Katalog
    Route::get('/katalog', function () {
        $barangs = Barang::all();
        return view('katalog.index', compact('barangs'));
    })->name('katalog.index');

    // Sewa
    Route::post('/barangs/{barang}/sewa', [SewaController::class, 'store'])->name('sewas.store');

    // Riwayat Sewa Saya
    Route::get('/sewas', function () {
        $sewas = auth()->user()->sewas()->with('barang')->latest()->get();
        return view('sewas.index', compact('sewas'));
    })->name('sewas.index');
});

// route admin
Route::middleware(['auth', 'admin'])->group(function () {
    // Kelola Barang
    Route::resource('barangs', BarangController::class)->except(['create', 'show']);

    // Kelola Sewa (Admin List)
    Route::get('/admin/sewas', function () {
        $sewas = Sewa::with(['user', 'barang'])->latest()->get();
        return view('admin.sewas.index', compact('sewas'));
    })->name('admin.sewas.index');

    // Update Status & Denda
    Route::patch('/admin/sewas/{id}', [SewaController::class, 'update'])->name('admin.sewas.update');

    // hapus sewa
    Route::delete('/admin/sewas/{id}', [SewaController::class, 'destroy'])->name('admin.sewas.destroy');
});

require __DIR__ . '/auth.php';