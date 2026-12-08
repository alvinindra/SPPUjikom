<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Controller;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\SppController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\KelasController;

Auth::routes(['register' => false, 'reset' => false, 'verify' => false, 'confirm' => false]);

//Root
Route::get('/privacy', [Controller::class, 'privacy'])->name('privacy.page');

Route::middleware(['auth:web'])->group(function () {

    //Home
    Route::get('/', [HomeController::class, 'dashboard'])->name('users.dashboard');
    Route::post('cetak-laporan-harian', [HomeController::class, 'cetak'])->name('laporan-harian.cetak');
    Route::post('export-laporan-harian', [HomeController::class, 'export'])->name('laporan-harian.export');

    //Admin & Petugas
    Route::get('/manage/users', [UserController::class, 'manage_users'])->name('admin.manage.users');
    Route::get('/user/add', [UserController::class, 'create_user'])->name('admin.create.user');
    Route::post('/user/add', [UserController::class, 'store_user'])->name('admin.store.user');
    Route::get('/user/edit/{user}', [UserController::class, 'edit_user'])->name('admin.edit.user');
    Route::post('/user/edit/{user}', [UserController::class, 'update_user'])->name('admin.update.user');
    Route::post('/user/delete/{user}', [UserController::class, 'delete_user'])->name('admin.delete.user');

    //Transaksi SPP
    Route::get('/spp/transaksi', [TransaksiController::class, 'index'])->name('transaksi.index');
    Route::get('/spp/pay/{id}', [TransaksiController::class, 'pay'])->name('transaksi.pay');
    Route::get('/spp/cancel/{id}', [TransaksiController::class, 'cancel'])->name('transaksi.cancel');
    Route::post('print-spp/{id}', [TransaksiController::class, 'print'])->name('transaksi.cetak');
    Route::get('export-transaksi/{id}', [TransaksiController::class, 'export'])->name('transaksi.export');

    //SPP
    Route::get('/manage/spp', [SppController::class, 'manage_spp'])->name('spp.manage');
    Route::get('/spp/add', [SppController::class, 'create'])->name('spp.create');
    Route::post('/spp/add', [SppController::class, 'store'])->name('spp.store');
    Route::get('spp/edit/{id}', [SppController::class, 'edit'])->name('spp.edit');
    Route::post('spp/edit/{id}', [SppController::class, 'update'])->name('spp.update');
    Route::post('spp/delete/{id}', [SppController::class, 'delete'])->name('spp.delete');

    //Siswa
    Route::get('/manage/siswa', [SiswaController::class, 'manage_siswa'])->name('siswa.manage');
    Route::get('/siswa/add', [SiswaController::class, 'create'])->name('siswa.create');
    Route::post('/siswa/add', [SiswaController::class, 'store'])->name('siswa.store');
    Route::get('siswa/detail/{id}', [SiswaController::class, 'show'])->name('siswa.show');
    Route::get('siswa/edit/{id}', [SiswaController::class, 'edit'])->name('siswa.edit');
    Route::post('siswa/edit/{id}', [SiswaController::class, 'update'])->name('siswa.update');
    Route::post('siswa/delete/{id}', [SiswaController::class, 'delete'])->name('siswa.delete');
    Route::get('export-siswa', [SiswaController::class, 'export'])->name('siswa.export');

    //Kelas
    Route::get('/manage/kelas', [KelasController::class, 'manage_kelas'])->name('kelas.manage');
    Route::get('/kelas/add', [KelasController::class, 'create'])->name('kelas.create');
    Route::post('/kelas/add', [KelasController::class, 'store'])->name('kelas.store');
    Route::get('kelas/edit/{id}', [KelasController::class, 'edit'])->name('kelas.edit');
    Route::post('kelas/edit/{id}', [KelasController::class, 'update'])->name('kelas.update');
    Route::post('kelas/delete/{id}', [KelasController::class, 'delete'])->name('kelas.delete');
});
