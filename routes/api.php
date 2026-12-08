<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SppController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\KelasController;

Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});

Route::middleware('auth:api')->post('/spp/list', [SppController::class, 'api_list_spp'])->name('api.list.dataspp');

Route::middleware('auth:api')->post('/siswa/list', [SiswaController::class, 'api_list_siswa'])->name('api.list.datasiswa');
Route::middleware('auth:api')->post('/siswa/edit/{id}', [SiswaController::class, 'api_edit_siswa'])->name('api.siswa.edit');

Route::middleware('auth:api')->post('/kelas/list', [KelasController::class, 'api_list_kelas'])->name('api.list.datakelas');
