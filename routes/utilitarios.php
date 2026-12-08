<?php

use App\Http\Controllers\ArquivoController;
use App\Http\Controllers\ArquivoUtilitarioController;
use App\Http\Controllers\QrCodeController;
use Illuminate\Support\Facades\Route;

Route::get('/utilitarios/qrcode', [QrCodeController::class, 'index'])->name('utilitarios.qrcode');
Route::post('/utilitarios/qrcode/preview', [QrCodeController::class, 'visualizar'])->name('utilitarios.qrcode.preview');
Route::post('/utilitarios/qrcode', [QrCodeController::class, 'gerar'])->name('utilitarios.qrcode.post');

Route::get('/utilitarios/hash', [ArquivoUtilitarioController::class, 'hash'])->name('utilitarios.hash');
Route::post('/utilitarios/hash', [ArquivoUtilitarioController::class, 'calcularHash'])->name('utilitarios.hash.post');

Route::get('/utilitarios/compactar-zip', [ArquivoController::class, 'compactar'])
    ->name('utilitarios.compactar_zip');
Route::post('/utilitarios/compactar-zip', [ArquivoController::class, 'processarCompactacao'])
    ->name('utilitarios.compactar_zip.post');

Route::get('/utilitarios/renomeador', [ArquivoUtilitarioController::class, 'renomeador'])
    ->name('utilitarios.renomeador');
Route::post('/utilitarios/renomeador', [ArquivoUtilitarioController::class, 'processarRenomeador'])
    ->name('utilitarios.renomeador.post');

Route::get('/utilitarios/organizador', [ArquivoUtilitarioController::class, 'organizador'])
    ->name('utilitarios.organizador');
Route::post('/utilitarios/organizador', [ArquivoUtilitarioController::class, 'processarOrganizador'])
    ->name('utilitarios.organizador.post');

