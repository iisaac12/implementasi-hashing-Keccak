<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HashController;

/*
|--------------------------------------------------------------------------
| Web Routes - Aplikasi Hashing & Verifikasi Integritas Data
|--------------------------------------------------------------------------
| Terdapat dua fitur utama:
|   1. Generate Hash  → menghitung hash dari teks atau file
|   2. Verify Integrity → membandingkan hash input dengan hash yang dihitung
|--------------------------------------------------------------------------
*/

// Halaman utama (berisi dua form: generate & verify)
Route::get('/', [HashController::class, 'index'])->name('home');

// Proses generate hash dari teks atau file
Route::post('/generate', [HashController::class, 'generate'])->name('hash.generate');

// Proses verifikasi integritas data
Route::post('/verify', [HashController::class, 'verify'])->name('hash.verify');
