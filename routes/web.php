<?php

use App\Http\Controllers\KeluargaController;
use App\Http\Controllers\KontakController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PesantrenController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\SejarahController;
use App\Http\Controllers\StrukturalController;
use App\Http\Controllers\VisiMisiController;
use Inertia\Inertia;
Route::get('/', function () {
    return view('welcome');
});

// Halaman Utama Landing Page
Route::get('/', [PesantrenController::class, 'index'])->name('home');

// Endpoint untuk menerima kiriman data dari Form Pendaftaran
Route::post('/daftar-santri', [PesantrenController::class, 'storeRegistration'])->name('daftar.store');

Route::get('/berita', [PostController::class, 'index'])->name('berita');
Route::get('/berita/{slug}', [PostController::class, 'show'])->name('berita.show');

Route::get('/sejarah', [SejarahController::class, 'index'])->name('sejarah');
Route::get('/struktural', [StrukturalController::class, 'index'])->name('struktural');
Route::get('/visimisi', [VisiMisiController::class, 'index'])->name('visimisi');
Route::get('/kontak', [KontakController::class, 'index'])->name('kontak');
Route::get('/programs', [ProgramController::class, 'index'])->name('programs');
Route::get('/keluarga', [KeluargaController::class, 'index'])->name('keluarga');
Route::get('/keluarga/{slug}', [KeluargaController::class, 'show'])
    ->name('keluarga.show');