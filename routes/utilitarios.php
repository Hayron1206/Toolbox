<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArquivoController;

Route::view('/utilitarios/qrcode', 'ferramentas.utilitarios.qrcode')->name('utilitarios.qrcode');
Route::view('/utilitarios/hash', 'ferramentas.utilitarios.hash')->name('utilitarios.hash');
Route::get('/utilitarios/compactar-zip', [ArquivoController::class, 'compactar'])->name('utilitarios.compactar_zip');
Route::post('/utilitarios/compactar-zip', [ArquivoController::class, 'processarCompactacao'])->name('utilitarios.compactar_zip.post');
Route::get('/utilitarios/renomeador', function () {
    return 'Página Renomeador';
})->name('utilitarios.renomeador');
Route::get('/utilitarios/organizador', function () {
    return 'Página Organizador';
})->name('utilitarios.organizador');
