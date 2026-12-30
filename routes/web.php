<?php

use App\Http\Controllers\Petugas\AkunController;
use App\Http\Controllers\Petugas\ArsipController;
use App\Http\Controllers\Petugas\BeritaController as KelolaBeritaController;
use App\Http\Controllers\Petugas\DasborController;
use App\Http\Controllers\Petugas\LogController;
use App\Http\Controllers\Petugas\MasukController;
use App\Http\Controllers\Petugas\OperatorController;
use App\Http\Controllers\Petugas\PengaturanController;
use App\Http\Controllers\Petugas\PermohonanController;
use App\Http\Controllers\Publik\BerandaController;
use App\Http\Controllers\Publik\BeritaController;
use App\Http\Controllers\Publik\PengajuanController;
use App\Http\Controllers\Publik\StatusController;
use Illuminate\Support\Facades\Route;

/* ---------- Warga, tanpa login ---------- */
Route::get('/', [BerandaController::class, 'index'])->name('beranda');
Route::get('/layanan', [BerandaController::class, 'layanan'])->name('layanan');
Route::get('/profil', [BerandaController::class, 'profil'])->name('profil');
Route::get('/kontak', [BerandaController::class, 'kontak'])->name('kontak');
Route::get('/berita', [BeritaController::class, 'index'])->name('berita');
Route::get('/berita/{berita:slug}', [BeritaController::class, 'baca'])->name('berita.baca');
Route::get('/berita/{berita:slug}/gambar', [BeritaController::class, 'gambar'])->name('berita.gambar');
Route::get('/logo', [BerandaController::class, 'logo'])->name('logo');

Route::get('/ajukan', [PengajuanController::class, 'form'])->name('ajukan');
Route::post('/ajukan', [PengajuanController::class, 'simpan'])->middleware('throttle:pengajuan')->name('ajukan.simpan');
Route::get('/ajukan/berhasil', [PengajuanController::class, 'berhasil'])->name('ajukan.berhasil');

Route::get('/cek-status', [StatusController::class, 'form'])->name('status');
Route::post('/cek-status', [StatusController::class, 'cek'])->middleware('throttle:cek-status')->name('status.cek');
Route::get('/cek-status/hasil', [StatusController::class, 'hasil'])->name('status.hasil');
Route::get('/cek-status/unduh', [StatusController::class, 'unduh'])->name('status.unduh');

/* ---------- Login petugas ---------- */
Route::middleware('guest')->group(function () {
    Route::get('/masuk', [MasukController::class, 'form'])->name('masuk');
    Route::post('/masuk', [MasukController::class, 'proses'])->name('masuk.proses');
    Route::view('/lupa-password', 'petugas.lupa')->name('lupa');
});
Route::post('/keluar', [MasukController::class, 'keluar'])->middleware('auth')->name('keluar');

/* ---------- Halaman petugas ---------- */
Route::prefix('petugas')->name('petugas.')->middleware(['auth', 'auth.session', 'sesi.petugas'])->group(function () {
    Route::get('/', DasborController::class)->name('dasbor');
    Route::get('/akun', [AkunController::class, 'form'])->name('akun');
    Route::put('/akun', [AkunController::class, 'simpan'])->name('akun.simpan');

    // Operator
    Route::middleware('can:kelola-surat')->group(function () {
        Route::get('/permohonan', [PermohonanController::class, 'index'])->name('permohonan');
        Route::get('/permohonan/{permohonan}', [PermohonanController::class, 'lihat'])->name('permohonan.lihat');
        Route::get('/permohonan/{permohonan}/ubah', [PermohonanController::class, 'ubah'])->name('permohonan.ubah');
        Route::put('/permohonan/{permohonan}', [PermohonanController::class, 'simpan'])->name('permohonan.simpan');
        Route::get('/permohonan/{permohonan}/pratinjau', [PermohonanController::class, 'pratinjau'])->name('permohonan.pratinjau');
        Route::post('/permohonan/{permohonan}/setujui', [PermohonanController::class, 'setujui'])->name('permohonan.setujui');
        Route::post('/permohonan/{permohonan}/tolak', [PermohonanController::class, 'tolak'])->name('permohonan.tolak');

        Route::get('/cetak', [ArsipController::class, 'antreanCetak'])->name('cetak');
        Route::get('/arsip', [ArsipController::class, 'index'])->name('arsip');
        Route::get('/arsip/{arsip}/cetak', [ArsipController::class, 'cetak'])->name('arsip.cetak');
        Route::get('/arsip/{arsip}/unduh', [ArsipController::class, 'unduh'])->name('arsip.unduh');
    });

    // Admin
    Route::middleware('can:kelola-sistem')->group(function () {
        Route::get('/operator', [OperatorController::class, 'index'])->name('operator');
        Route::get('/operator/tambah', [OperatorController::class, 'tambah'])->name('operator.tambah');
        Route::post('/operator', [OperatorController::class, 'simpan'])->name('operator.simpan');
        Route::get('/operator/{operator}/ubah', [OperatorController::class, 'ubah'])->name('operator.ubah');
        Route::put('/operator/{operator}', [OperatorController::class, 'perbarui'])->name('operator.perbarui');

        Route::get('/berita', [KelolaBeritaController::class, 'index'])->name('berita');
        Route::get('/berita/tambah', [KelolaBeritaController::class, 'tambah'])->name('berita.tambah');
        Route::post('/berita', [KelolaBeritaController::class, 'simpan'])->name('berita.simpan');
        Route::get('/berita/{berita}/ubah', [KelolaBeritaController::class, 'ubah'])->name('berita.ubah');
        Route::put('/berita/{berita}', [KelolaBeritaController::class, 'perbarui'])->name('berita.perbarui');
        Route::delete('/berita/{berita}', [KelolaBeritaController::class, 'hapus'])->name('berita.hapus');

        Route::get('/log', LogController::class)->name('log');

        Route::get('/pengaturan', [PengaturanController::class, 'form'])->name('pengaturan');
        Route::put('/pengaturan', [PengaturanController::class, 'simpan'])->name('pengaturan.simpan');
        Route::put('/jenis-surat/{jenis}', [PengaturanController::class, 'simpanJenis'])->name('jenis.simpan');
    });
});
