<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Admin\StafController;
use App\Http\Controllers\Petugas\PasienController;
use App\Http\Controllers\Petugas\AntrianController;

Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('beranda')
        : redirect()->route('login');
});

Route::middleware('guest')->group(function(){
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function (){
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    //sementara
Route::get('/beranda', function () {
    return match (Auth::user()->role) {
        'admin' => redirect()->route('admin.staf.index'),
        'petugas' => redirect()->route('petugas.pasien.index'),
        'dokter' => view('beranda'),
        default => abort(403),
    };
})->name('beranda');

Route::middleware('peran:admin')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/staf', [StafController::class, 'index'])->name('staf.index');
    Route::get('/staf/tambah', [StafController::class, 'create'])->name('staf.create');
    Route::post('/staf', [StafController::class, 'store'])->name('staf.store');
    Route::post('/staf/{staf}/reset-password', [StafController::class, 'resetPassword'])->name('staf.reset');
    Route::post('/staf/{staf}/toggle', [StafController::class, 'toggleAktif'])->name('staf.toggle');
});

Route::middleware('peran:petugas')->prefix('petugas')->name('petugas.')->group(function () {
    Route::get('/pasien', [PasienController::class, 'index'])->name('pasien.index');
    Route::get('/pasien/baru', [PasienController::class, 'create'])->name('pasien.create');
    Route::post('/pasien', [PasienController::class, 'store'])->name('pasien.store');
    Route::post('/pasien/{pasien}/password', [PasienController::class, 'aturPassword'])->name('pasien.password');
    
    Route::get('/antrian', [AntrianController::class, 'index'])->name('antrian.index');
    Route::get('/antrian/buat', [AntrianController::class, 'create'])->name('antrian.create');
    Route::post('/antrian', [AntrianController::class, 'store'])->name('antrian.store');
    Route::get('/antrian/{kunjungan}/tiket', [AntrianController::class, 'tiket'])->name('antrian.tiket');
    Route::post('/antrian/{kunjungan}/batal', [AntrianController::class, 'batal'])->name('antrian.batal');
});
});