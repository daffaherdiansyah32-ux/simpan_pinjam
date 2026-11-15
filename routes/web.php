<?php

use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PinjamanController;
use App\Http\Controllers\SimpananController;
use App\Models\Anggota;
use App\Models\Pinjaman;
use App\Models\Simpanan;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route(auth()->check() ? 'dashboard' : 'login'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        $anggotaIds = auth()->user()->anggotas()->pluck('id');

        return view('dashboard', [
            'jumlahAnggota' => Anggota::whereIn('id', $anggotaIds)->count(),
            'jumlahSimpanan' => Simpanan::whereIn('anggota_id', $anggotaIds)->count(),
            'jumlahPinjaman' => Pinjaman::whereIn('anggota_id', $anggotaIds)->count(),
            'totalSimpanan' => Simpanan::whereIn('anggota_id', $anggotaIds)->sum('jumlah'),
            'totalPinjaman' => Pinjaman::whereIn('anggota_id', $anggotaIds)->sum('jumlah'),
        ]);
    })->name('dashboard');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::resource('anggota', AnggotaController::class)
        ->except(['show'])
        ->parameters(['anggota' => 'anggota']);
    Route::resource('simpanan', SimpananController::class)->except(['show']);
    Route::resource('pinjaman', PinjamanController::class)->except(['show']);

    Route::prefix('laporan')->name('laporan.')->group(function () {
        Route::get('/anggota', [LaporanController::class, 'anggota'])->name('anggota');
        Route::get('/simpanan', [LaporanController::class, 'simpanan'])->name('simpanan');
        Route::get('/pinjaman', [LaporanController::class, 'pinjaman'])->name('pinjaman');
    });
});
