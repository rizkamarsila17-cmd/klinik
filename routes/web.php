<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Admin\StafController;

Route::get('/', fn () => redirect()->route('login'));

Route::middleware('guest')->group(function(){
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function (){
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    //sementara
    Route::get('/beranda', function() {
        return match (Auth::user()->role){
            'admin' => 'Beranda admin',
            'petugas' => 'Beranda petugas',
            'dokter' => 'Beranda dokter',
            default => abort(403),
        };
    })->name('beranda');
});

Route::get('/beranda', function () {
    return match (auth()->user()->role) {
        'admin' => redirect()->route('admin.staf.index'),
        default => view('beranda'),
    };
})->name('beranda');
Route::middleware('peran:admin')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/staf', [StafController::class, 'index'])->name('staf.index');
    Route::get('/staf/tambah', [StafController::class, 'create'])->name('staf.create');
    Route::post('/staf', [StafController::class, 'store'])->name('staf.store');
    Route::post('/staf/{staf}/reset-password', [StafController::class, 'resetPassword'])->name('staf.reset');
    Route::post('/staf/{staf}/toggle', [StafController::class, 'toggleAktif'])->name('staf.toggle');
});