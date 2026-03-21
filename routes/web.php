<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth; // Adicionamos isto para as rotas de login
use App\Http\Controllers\HomeController;
use App\Http\Controllers\TextoController;
use App\Http\Controllers\PdfController;
use App\Http\Controllers\ImagemController;

// 1. Rotas de Autenticação (Login, Registo, etc)
// Ficam de fora do bloqueio, senão ninguém consegue aceder à tela de login!
Auth::routes();


// 2. O GUARDA-COSTAS: Tudo dentro deste grupo exige Login
Route::middleware(['auth'])->group(function () {

    // Redireciona o /home chato do Laravel para a nossa página principal /
    Route::redirect('/home', '/');

    // Rota para a página inicial (Dashboard)
    Route::get('/', [HomeController::class, 'index'])->name('home');


    // O 'group' já adiciona o prefixo 'ferramentas.' automaticamente no name() de cada rota interna
    Route::prefix('ferramentas')->name('ferramentas.')->group(function () {
        
        // --- TEXTO E LISTAS ---
        Route::get('/texto/duplicatas', [TextoController::class, 'duplicatas'])->name('texto.duplicatas');
        Route::post('/texto/duplicatas', [TextoController::class, 'processarDuplicatas'])->name('texto.duplicatas.post');
        
        Route::get('/texto/limpador', [TextoController::class, 'limpador'])->name('texto.limpador');
        Route::post('/texto/limpador', [TextoController::class, 'processarLimpador'])->name('texto.limpador.post');
        
        Route::get('/texto/comparador', [TextoController::class, 'comparador'])->name('texto.comparador');
        Route::post('/texto/comparador', [TextoController::class, 'processarComparador'])->name('texto.comparador.post');
        
        Route::get('/texto/separador', [TextoController::class, 'separador'])->name('texto.separador');
        Route::post('/texto/separador', [TextoController::class, 'processarSeparador'])->name('texto.separador.post');

        // --- PLANILHAS ---
        Route::get('/planilhas/unir', function() { return 'Página Unir Planilhas'; })->name('planilhas.unir');
        Route::get('/planilhas/divisor', function() { return 'Página Divisor'; })->name('planilhas.divisor');

        // --- PDF ---
        Route::get('/pdf/juntar', [PdfController::class, 'juntar'])->name('pdf.juntar');
        Route::post('/pdf/juntar', [PdfController::class, 'processarJuntar'])->name('pdf.juntar.post');
        Route::get('/pdf/imagens-para-pdf', [PdfController::class, 'imagensParaPdf'])->name('pdf.imagens_para_pdf');
        Route::post('/pdf/imagens-para-pdf', [PdfController::class, 'processarImagensParaPdf'])->name('pdf.imagens_para_pdf.post');

        // --- IMAGEM ---
        Route::get('/imagem/redimensionar', [ImagemController::class, 'redimensionar'])->name('imagem.redimensionar');
        Route::post('/imagem/redimensionar', [ImagemController::class, 'processarRedimensionar'])->name('imagem.redimensionar.post');
        Route::get('/imagem/comprimir', [ImagemController::class, 'comprimir'])->name('imagem.comprimir');
        Route::post('/imagem/comprimir', [ImagemController::class, 'processarComprimir'])->name('imagem.comprimir.post');
        Route::get('/imagem/pdf-para-imagens', [ImagemController::class, 'pdfParaImagens'])->name('imagem.pdf_para_imagens');
        Route::post('/imagem/pdf-para-imagens', [ImagemController::class, 'processarPdfParaImagens'])->name('imagem.pdf_para_imagens.post');

        // --- UTILITÁRIOS ---
        Route::get('/utilitarios/qrcode', function() { return 'Página QR Code'; })->name('utilitarios.qrcode');
        Route::get('/utilitarios/hash', function() { return 'Página Hash'; })->name('utilitarios.hash');
        Route::get('/utilitarios/renomeador', function() { return 'Página Renomeador'; })->name('utilitarios.renomeador');
        Route::get('/utilitarios/organizador', function() { return 'Página Organizador'; })->name('utilitarios.organizador');

    });
});