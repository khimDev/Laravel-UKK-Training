<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\BukuController;
use App\Models\Buku;
use App\Models\Siswa;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $totalBuku = Buku::count();
    $totalSiswa = Siswa::count();
    $totalStok = Buku::sum('stok');
    $recentBukus = Buku::with('kategori')->latest()->take(5)->get();

    return view('dashboard', compact('totalBuku', 'totalSiswa', 'totalStok', 'recentBukus'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    Route::middleware('role:admin')->group(function () {
        Route::resource('siswa', SiswaController::class);
        Route::resource('buku', BukuController::class);
    });
});

require __DIR__.'/auth.php';
