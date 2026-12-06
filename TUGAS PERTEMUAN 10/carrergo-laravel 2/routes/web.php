<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PerusahaanController;

Route::get('/', function () {
    return redirect('/perusahaan');
});

Route::get('/perusahaan', [PerusahaanController::class, 'index']);
Route::get('/perusahaan/tambah', [PerusahaanController::class, 'create']);
Route::post('/perusahaan/store', [PerusahaanController::class, 'store']);
Route::get('/perusahaan/edit/{id}', [PerusahaanController::class, 'edit']);
Route::put('/perusahaan/update/{id}', [PerusahaanController::class, 'update']);
Route::get('/perusahaan/hapus/{id}', [PerusahaanController::class, 'delete']);
Route::delete('/perusahaan/destroy/{id}', [PerusahaanController::class, 'destroy']);
Route::get('/perusahaan/cetak', [PerusahaanController::class, 'cetak']);
