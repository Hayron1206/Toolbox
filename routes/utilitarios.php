<?php

use App\Http\Controllers\ArquivoController;
use App\Http\Controllers\QrCodeController;
use Illuminate\Support\Facades\Route;

Route::get('/utilitarios/qrcode', [QrCodeController::class, 'index'])->name('utilitarios.qrcode');
Route::post('/utilitarios/qrcode/preview', [QrCodeController::class, 'visualizar'])->name('utilitarios.qrcode.preview');
Route::post('/utilitarios/qrcode', [QrCodeController::class, 'gerar'])->name('utilitarios.qrcode.post');

Route::view('/utilitarios/hash', 'ferramentas.utilitarios.hash')->name('utilitarios.hash');

Route::get('/utilitarios/compactar-zip', [ArquivoController::class, 'compactar'])
    ->name('utilitarios.compactar_zip');
Route::post('/utilitarios/compactar-zip', [ArquivoController::class, 'processarCompactacao'])
    ->name('utilitarios.compactar_zip.post');

Route::get('/utilitarios/renomeador', function () {
    return 'Página Renomeador';
})->name('utilitarios.renomeador');

Route::get('/utilitarios/organizador', function () {
    return 'Página Organizador';
})->name('utilitarios.organizador');

