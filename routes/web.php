<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\Instruktur;
use App\Http\Controllers\Peserta;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);
    Route::get('/daftar-akun', [RegisterController::class, 'create'])->name('register');
    Route::post('/daftar-akun', [RegisterController::class, 'store']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
    Route::get('/beranda', BerandaController::class)->name('beranda');

    Route::middleware('peran:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::resource('kelas', Admin\KelasController::class)
            ->parameters(['kelas' => 'kelas'])->except('destroy');
        Route::post('kelas/{kelas}/status', [Admin\KelasController::class, 'ubahStatus'])->name('kelas.status');
        Route::post('kelas/{kelas}/pertemuan', [Admin\PertemuanController::class, 'store'])->name('pertemuan.store');
        Route::delete('pertemuan/{pertemuan}', [Admin\PertemuanController::class, 'destroy'])->name('pertemuan.destroy');

        Route::get('pendaftaran', [Admin\PendaftaranController::class, 'index'])->name('pendaftaran.index');
        Route::get('pendaftaran/{pendaftaran}', [Admin\PendaftaranController::class, 'show'])->name('pendaftaran.show');
        Route::post('pendaftaran/{pendaftaran}/terima', [Admin\PendaftaranController::class, 'terima'])->name('pendaftaran.terima');
        Route::post('pendaftaran/{pendaftaran}/tolak', [Admin\PendaftaranController::class, 'tolak'])->name('pendaftaran.tolak');

        Route::get('instruktur', [Admin\InstrukturController::class, 'index'])->name('instruktur.index');
        Route::post('instruktur', [Admin\InstrukturController::class, 'store'])->name('instruktur.store');
    });

    Route::middleware('peran:instruktur')->prefix('instruktur')->name('instruktur.')->group(function () {
        Route::get('kelas', [Instruktur\KelasController::class, 'index'])->name('kelas.index');
        Route::get('kelas/{kelas}', [Instruktur\KelasController::class, 'show'])->name('kelas.show');
        Route::get('pertemuan/{pertemuan}/presensi', [Instruktur\PresensiController::class, 'edit'])->name('presensi.edit');
        Route::post('pertemuan/{pertemuan}/presensi', [Instruktur\PresensiController::class, 'update'])->name('presensi.update');
        Route::post('pendaftaran/{pendaftaran}/nilai', [Instruktur\NilaiController::class, 'update'])->name('nilai.update');
        Route::post('kelas/{kelas}/finalisasi', [Instruktur\KelasController::class, 'finalisasi'])->name('kelas.finalisasi');
    });

    Route::middleware('peran:peserta')->prefix('peserta')->name('peserta.')->group(function () {
        Route::get('ringkasan', [Peserta\RingkasanController::class, 'index'])->name('ringkasan');
        Route::get('kelas', [Peserta\KelasController::class, 'index'])->name('kelas.index');
        Route::get('kelas/{kelas}', [Peserta\KelasController::class, 'show'])->name('kelas.show');
        Route::post('kelas/{kelas}/daftar', [Peserta\PendaftaranController::class, 'store'])->name('pendaftaran.store');
        Route::get('pendaftaran', [Peserta\PendaftaranController::class, 'index'])->name('pendaftaran.index');
    });
});