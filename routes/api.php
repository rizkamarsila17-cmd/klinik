<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PasienAuthController;
use App\Http\Controllers\Api\AntrianPasienController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/pasien/login', [PasienAuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/pasien/poli', [AntrianPasienController::class, 'index']);
    Route::post('/pasien/antrian', [AntrianPasienController::class, 'buat']);
    Route::get('/pasien/antrian-saya', [AntrianPasienController::class, 'saya']);
});