<?php

use App\Http\Controllers\PdfController;
use Illuminate\Support\Facades\Route;

Route::get('/pdf/juntar', [PdfController::class, 'juntar'])->name('pdf.juntar');
Route::post('/pdf/juntar', [PdfController::class, 'processarJuntar'])->name('pdf.juntar.post');

Route::get('/pdf/imagens-para-pdf', [PdfController::class, 'imagensParaPdf'])->name('pdf.imagens_para_pdf');
Route::post('/pdf/imagens-para-pdf', [PdfController::class, 'processarImagensParaPdf'])->name('pdf.imagens_para_pdf.post');

Route::get('/pdf/comprimir', [PdfController::class, 'comprimirPdf'])->name('pdf.comprimirpdf');
Route::post('/pdf/comprimir', [PdfController::class, 'processarComprimirPdf'])->name('pdf.comprimir.post');
