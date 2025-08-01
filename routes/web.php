<?php

use App\Http\Controllers\PinjamRuanganController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\Admin;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('pinjam_ruangan', PinjamRuanganController::class);
    Route::resource('user', UserController::class)->middleware('is_admin');

    Route::get('KiHadjarDewantara', [PinjamRuanganController::class, 'roomsA'])->name('pinjam_ruangan.roomsA');
    Route::get('Ruangan R.A.Kartini', [PinjamRuanganController::class, 'roomsB'])->name('pinjam_ruangan.roomsB');
    Route::get('Ruangan Dewi Sartika', [PinjamRuanganController::class, 'roomsC'])->name('pinjam_ruangan.roomsC');
    Route::get('Ruangan dr.Wahidin Sudirohusodo', [PinjamRuanganController::class, 'roomsD'])->name('pinjam_ruangan.roomsD');
});



require __DIR__ . '/auth.php';
