<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Petugas\PenyerahanObatController;
use App\Http\Controllers\Admin\StafController;
use App\Http\Controllers\Petugas\PasienController;
use App\Http\Controllers\Petugas\AntrianController;
use App\Http\Controllers\Dokter\PeriksaController;
use App\Http\Controllers\Petugas\StokController;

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
        'dokter' => redirect()->route('dokter.antrian.index'),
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
    Route::post('/pasien/import', [PasienController::class, 'importCsv'])
    ->name('pasien.import');
    
    Route::get('/antrian', [AntrianController::class, 'index'])->name('antrian.index');
    Route::get('/antrian/buat', [AntrianController::class, 'create'])->name('antrian.create');
    Route::post('/antrian', [AntrianController::class, 'store'])->name('antrian.store');
    Route::get('/antrian/{kunjungan}/tiket', [AntrianController::class, 'tiket'])->name('antrian.tiket');
    Route::post('/antrian/{kunjungan}/batal', [AntrianController::class, 'batal'])->name('antrian.batal');

    Route::get('/stok', [StokController::class, 'index'])->name('stok.index');
    Route::get('/stok/masuk', [StokController::class, 'create'])->name('stok.create');
    Route::post('/stok', [StokController::class, 'store'])->name('stok.store');
    Route::post('/stok/{obat}/harga', [StokController::class, 'ubahHarga'])->name('stok.harga');

    Route::post('/stok/import-obat', [StokController::class, 'importObat'])->name('stok.import-obat');
    Route::post('/stok/import-batch', [StokController::class, 'importBatch'])->name('stok.import-batch');

    Route::get('/stok/riwayat', [StokController::class, 'riwayat'])->name('stok.riwayat');

    Route::get('/penyerahan-obat', [PenyerahanObatController::class, 'index'])
    ->name('penyerahan-obat.index');
    Route::get('/penyerahan-obat/{kunjungan}', [PenyerahanObatController::class, 'show'])
    ->name('penyerahan-obat.show');
    Route::post('/penyerahan-obat/{kunjungan}', [PenyerahanObatController::class, 'serahkan'])
    ->name('penyerahan-obat.serahkan');

    Route::post('/stok/isi-harga', [StokController::class, 'isiHargaDariPusatFarmasi'])
    ->name('stok.isi-harga');
});

Route::middleware('peran:dokter')->prefix('dokter')->name('dokter.')->group(function () {
    Route::get('/antrian', [PeriksaController::class, 'index'])->name('antrian.index');
    Route::get('/riwayat', [PeriksaController::class, 'riwayat'])->name('riwayat.index');
    Route::get('/laporan', [PeriksaController::class, 'laporan'])->name('laporan.index');
    Route::post('/antrian/{kunjungan}/mulai', [PeriksaController::class, 'mulai'])->name('periksa.mulai');
    Route::get('/antrian/{kunjungan}/periksa', [PeriksaController::class, 'form'])->name('periksa.form');
    Route::post('/anahhntrian/{kunjungan}/resep', [PeriksaController::class, 'tambahObat'])->name('periksa.tambah');
    Route::delete('/antrian/{kunjungan}/resep/{item}', [PeriksaController::class, 'hapusObat'])->name('periksa.hapus');
    Route::post('/antrian/{kunjungan}/selesai', [PeriksaController::class, 'selesai'])->name('periksa.selesai');
});

});