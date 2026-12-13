<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\Siswa;
use App\Http\Middleware\EnsureRole;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

Route::controller(LoginController::class)->group(function () {
    Route::get('/login', 'formSiswa')->name('login');
    Route::post('/login', 'masukSiswa')->name('login.proses');
    Route::get('/admin/login', 'formAdmin')->name('admin.login');
    Route::post('/admin/login', 'masukAdmin')->name('admin.login.proses');
    Route::post('/logout', 'keluar')->name('logout')->middleware('auth');
});

// Area siswa
Route::prefix('siswa')->name('siswa.')->middleware(EnsureRole::class . ':siswa')->group(function () {
    Route::get('dashboard', Siswa\DashboardController::class)->name('dashboard');
    Route::resource('kunjungan', Siswa\KunjunganController::class)
        ->parameters(['kunjungan' => 'kunjungan']);
    Route::get('profil', [ProfilController::class, 'show'])->name('profil');
});

// Area admin / guru BK
Route::prefix('admin')->name('admin.')->middleware(EnsureRole::class . ':admin')->group(function () {
    Route::get('dashboard', Admin\DashboardController::class)->name('dashboard');

    Route::get('kunjungan/cetak', [Admin\KunjunganController::class, 'cetak'])->name('kunjungan.cetak');
    Route::resource('kunjungan', Admin\KunjunganController::class)
        ->only(['index', 'show', 'update'])
        ->parameters(['kunjungan' => 'kunjungan']);

    Route::resource('siswa', Admin\SiswaController::class)
        ->except('show')
        ->parameters(['siswa' => 'siswa']);

    Route::get('hapus', [Admin\DataHapusController::class, 'index'])->name('hapus.index');
    Route::patch('hapus/{id}/pulihkan', [Admin\DataHapusController::class, 'pulihkan'])->name('hapus.pulihkan');
    Route::delete('hapus/{id}', [Admin\DataHapusController::class, 'hapusPermanen'])->name('hapus.permanen');

    Route::get('laporan', Admin\LaporanController::class)->name('laporan');
    Route::get('profil', [ProfilController::class, 'show'])->name('profil');
});
