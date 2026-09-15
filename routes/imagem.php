<?php

use App\Http\Controllers\ImagemController;
use Illuminate\Support\Facades\Route;

Route::get('/imagem/redimensionar', [ImagemController::class, 'redimensionar'])->name('imagem.redimensionar');
Route::post('/imagem/redimensionar', [ImagemController::class, 'processarRedimensionar'])->name('imagem.redimensionar.post');

Route::get('/imagem/comprimir', [ImagemController::class, 'comprimir'])->name('imagem.comprimir');
Route::post('/imagem/comprimir', [ImagemController::class, 'processarComprimir'])->name('imagem.comprimir.post');

Route::get('/imagem/pdf-para-imagens', [ImagemController::class, 'pdfParaImagens'])->name('imagem.pdf_para_imagens');
Route::post('/imagem/pdf-para-imagens', [ImagemController::class, 'processarPdfParaImagens'])->name('imagem.pdf_para_imagens.post');
