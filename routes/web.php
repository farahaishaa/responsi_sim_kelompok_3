<?php

use App\Http\Controllers\Admin\CatatanController as AdminCatatan;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\LayananController as AdminLayanan;
use App\Http\Controllers\Admin\ReservasiController as AdminReservasi;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PemesananController;
use App\Http\Middleware\BagikanTampilan;
use App\Http\Middleware\PetcareAuth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Route PetCare
|--------------------------------------------------------------------------
| Semua halaman melewati BagikanTampilan (zona waktu + variabel $t untuk Blade).
| Halaman yang butuh login memakai PetcareAuth; halaman admin memakai PetcareAuth:admin.
| Middleware dipanggil lewat nama kelasnya, jadi tidak perlu mengubah bootstrap/app.php.
*/
Route::middleware([BagikanTampilan::class])->group(function () {

    // Terbuka untuk semua pengunjung
    Route::get('/', [HomeController::class, 'beranda'])->name('beranda');
    Route::get('/layanan', [HomeController::class, 'layanan'])->name('layanan');
    Route::get('/panduan', [HomeController::class, 'panduan'])->name('panduan');

    Route::get('/masuk', [AuthController::class, 'formLogin'])->name('login');
    Route::post('/masuk', [AuthController::class, 'login'])->name('login.proses');
    Route::get('/daftar', [AuthController::class, 'formDaftar'])->name('register');
    Route::post('/daftar', [AuthController::class, 'daftar'])->name('register.proses');
    Route::post('/keluar', [AuthController::class, 'logout'])->name('logout');

    // Pemilik hewan (login)
    Route::middleware([PetcareAuth::class])->group(function () {
        Route::get('/pesan/{id}', [PemesananController::class, 'form'])->where('id', '[0-9]+')->name('pesan');
        Route::post('/pesan/{id}', [PemesananController::class, 'simpan'])->where('id', '[0-9]+')->name('pesan.simpan');
        Route::get('/bayar/{id}', [PemesananController::class, 'bayar'])->where('id', '[0-9]+')->name('bayar');
        Route::post('/bayar/{id}', [PemesananController::class, 'prosesBayar'])->where('id', '[0-9]+')->name('bayar.proses');
        Route::get('/sukses/{id}', [PemesananController::class, 'sukses'])->where('id', '[0-9]+')->name('sukses');
        Route::get('/riwayat', [PemesananController::class, 'riwayat'])->name('riwayat');
        Route::get('/riwayat/{id}/catatan', [PemesananController::class, 'catatan'])->where('id', '[0-9]+')->name('catatan');
    });

    // Admin
    Route::middleware([PetcareAuth::class . ':admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', fn() => redirect()->route('admin.dashboard'));
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/layanan', [AdminLayanan::class, 'index'])->name('layanan');
        Route::post('/layanan', [AdminLayanan::class, 'simpan'])->name('layanan.simpan');

        Route::get('/reservasi', [AdminReservasi::class, 'index'])->name('reservasi');
        Route::post('/reservasi', [AdminReservasi::class, 'ubahStatus'])->name('reservasi.status');

        Route::get('/catatan', [AdminCatatan::class, 'index'])->name('catatan');
        Route::get('/catatan/{id}', [AdminCatatan::class, 'detail'])->where('id', '[0-9]+')->name('catatan.detail');
        Route::post('/catatan/{id}', [AdminCatatan::class, 'simpan'])->where('id', '[0-9]+')->name('catatan.simpan');
    });
});
