<?php

use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\checklogin; 
use App\Http\Middleware\CheckRole;
use App\Models\Buku;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $buku = Buku::with('kategori')->latest()->take(4)->get();
    $totalBuku = Buku::count(); 
    $totalUser = User::count(); 
    return view('welcome', compact('buku', 'totalBuku', 'totalUser'));
})->name('welcome');

Route::get('login', [AuthController::class, 'login'])->name('login');
Route::post('login', [AuthController::class, 'loginProses'])->name('loginProses');
Route::get('register', [AuthController::class, 'register'])->name('register');
Route::post('register', [AuthController::class, 'registerProses'])->name('registerProses');
Route::get('logout',[AuthController::class, 'logout'])->name('logout');

Route::middleware([checklogin::class])->group(function () {

    Route::middleware([CheckRole::class . ':admin'])->group(function () {
        Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
        Route::resource('user', UserController::class);
        Route::resource('kategori', KategoriController::class);
        Route::resource('buku', BukuController::class);
        Route::resource('transaksi', PeminjamanController::class);
        Route::put('transaksi/{id}/kembalikan', [PeminjamanController::class, 'kembalikanBuku'])->name('transaksi.kembalikan');
    });

    Route::middleware([CheckRole::class . ':siswa'])->group(function () {

    Route::get('siswa/dashboard', [AnggotaController::class, 'index'])->name('siswa.dashboard');
    Route::get('siswa/kategori', [AnggotaController::class, 'kategori'])->name('siswa.kategori');
    Route::get('siswa/peminjaman', [AnggotaController::class, 'peminjaman'])->name('siswa.peminjaman');
    Route::post('siswa/peminjaman/store', [AnggotaController::class, 'storePeminjaman'])->name('siswa.storePeminjaman');
    Route::post('peminjaman/store', [PeminjamanController::class, 'store'])->name('peminjaman.store');
    Route::get('siswa/pengembalian', [AnggotaController::class, 'pengembalian'])->name('siswa.pengembalian');

    });

});