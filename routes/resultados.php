<?php

use App\Http\Controllers\ArquivoResultadoController;
use Illuminate\Support\Facades\Route;

Route::get('/resultado-arquivo/{token}', [ArquivoResultadoController::class, 'exibir'])->name('resultado_arquivo');
Route::get('/resultado-arquivo/{token}/preview', [ArquivoResultadoController::class, 'preview'])->name('resultado_arquivo.preview');
Route::get('/resultado-arquivo/{token}/download', [ArquivoResultadoController::class, 'baixar'])->name('resultado_arquivo.download');

