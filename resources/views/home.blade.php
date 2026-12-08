@extends('layouts.toolbox')

@section('title', 'Toolbox')

@section('content_header')
    <div class="d-flex align-items-center mt-3 ml-3">
        <div>
            <h1 class="font-weight-bold text-dark mb-0"><i class="fas fa-toolbox text-primary mr-2"></i><b>Toolbox</b></h1>
            <p class="text-muted mt-1 mb-0">Bem-vindo(a)! O seu canivete suíço de processamento de dados.</p>
        </div>
    </div>
@stop

@section('content')
<style>
    .tool-card {
        border-radius: 12px;
        transition: all 0.2s ease-in-out;
        border: 2px solid transparent;
        background-color: #ffffff;
    }

    .tool-card:hover {
        transform: translateY(-5px);
        border-color: #0067c0;
        box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
    }

    .tool-icon-wrapper {
        height: 80px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .tool-link {
        text-decoration: none !important;
        color: inherit;
    }

    .tool-card-container {
        position: relative;
    }

    .tool-favorite-form {
        position: absolute;
        top: 10px;
        right: 22px;
        z-index: 5;
    }

    .tool-favorite-button {
        width: 34px;
        height: 34px;
        padding: 0;
    }

    .card-disabled {
        opacity: 0.55;
        cursor: not-allowed;
        border: 2px dashed #e2e8f0;
        background-color: #f8fafc;
    }
    .card-disabled:hover {
        transform: none;
        border-color: #e2e8f0;
        box-shadow: none !important;
    }

    .category-pill {
        border-radius: 50rem;
        font-weight: 600;
        transition: all 0.15s ease-in-out;
    }

    .favorites-section-card {
        border-top: 3px solid #ffc107;
        border-radius: 12px;
    }
</style>

@php
    $catalogo = config('toolbox.tools', []);
    $ferramentasFavoritas = collect($favoritos)
        ->filter(fn (string $key) => isset($catalogo[$key]))
        ->unique()
        ->mapWithKeys(fn (string $key) => [$key => $catalogo[$key]]);
@endphp

@if (session('status'))
    <x-system-notification type="success" title="Favoritos" :message="session('status')" />
@endif

{{-- ==========================================
     HERO SEARCH BAR & CATEGORIAS
   ========================================== --}}
<div class="row justify-content-center mb-4">
    <div class="col-md-10 col-lg-8">
        <form id="home-tool-search-form" role="search">
            <div class="input-group input-group-lg shadow-sm">
                <input
                    type="search"
                    id="tool-search-input"
                    class="form-control form-control-lg"
                    placeholder="Buscar ferramentas por nome ou descrição..."
                    aria-label="Buscar ferramentas"
                    autocomplete="off"
                >
                <div class="input-group-append">
                    <button type="submit" class="btn btn-lg btn-default" aria-label="Buscar">
                        <i class="fa fa-search"></i>
                    </button>
                </div>
            </div>
        </form>

        <div class="d-flex flex-wrap justify-content-between align-items-start mt-2 px-1">
            <span id="tool-count-indicator" class="text-muted small mt-1" aria-live="polite">
                Exibindo todas as 21 ferramentas disponíveis
            </span>
            <div class="d-flex flex-column align-items-end text-right text-muted small mt-1">
                <span>Pressione <kbd>/</kbd> para buscar</span>
                <span>Pressione <kbd>Esc</kbd> para limpar</span>
            </div>
        </div>

        <div class="d-flex flex-wrap justify-content-center mt-3" id="category-pills" role="group" aria-label="Filtrar por categoria">
            <button type="button" class="btn btn-sm btn-primary category-pill m-1 active" data-category="all">Todas</button>
            <button type="button" class="btn btn-sm btn-outline-secondary category-pill m-1" data-category="imagens">Imagens</button>
            <button type="button" class="btn btn-sm btn-outline-secondary category-pill m-1" data-category="pdf">PDF</button>
            <button type="button" class="btn btn-sm btn-outline-secondary category-pill m-1" data-category="texto">Texto &amp; Listas</button>
            <button type="button" class="btn btn-sm btn-outline-secondary category-pill m-1" data-category="utilitarios">Utilitários</button>
            <button type="button" class="btn btn-sm btn-outline-secondary category-pill m-1" data-category="planilhas">Planilhas</button>
        </div>
    </div>
</div>

{{-- ==========================================
     SEÇÃO DE FAVORITOS NO TOPO
   ========================================== --}}
@if ($ferramentasFavoritas->isNotEmpty())
    <div class="card shadow-sm favorites-section-card mb-4" id="favorites-section">
        <div class="card-header bg-transparent border-bottom-0 pt-3 pb-1">
            <h5 class="text-muted text-uppercase font-weight-bold mb-0" style="letter-spacing: 1px; font-size: 0.9rem;">
                <i class="fas fa-star text-warning mr-1"></i> Favoritas
            </h5>
        </div>
        <div class="card-body pt-2 pb-1">
            <div class="row">
                @foreach ($ferramentasFavoritas as $toolKey => $ferramenta)
                    <div class="col-lg-3 col-md-4 col-sm-6 mb-4 tool-card-container">
                        <a href="{{ route($ferramenta['route']) }}" class="tool-link">
                            <div class="card shadow-sm tool-card h-100">
                                <div class="card-body text-center p-4">
                                    <div class="tool-icon-wrapper">
                                        <i class="{{ $ferramenta['icon'] }} fa-3x text-warning"></i>
                                    </div>
                                    <h5 class="font-weight-bold mt-3 text-dark">{{ $ferramenta['name'] }}</h5>
                                    <p class="text-muted small mb-0">{{ $ferramenta['description'] }}</p>
                                </div>
                            </div>
                        </a>
                        <x-tool-favorite-button :tool-key="$toolKey" :favorited="true" />
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endif

<div class="row" id="tools-catalog">
    {{-- ==========================================
         GRUPO 1: ARQUIVOS & IMAGENS
       ========================================== --}}
    <div class="col-12 mb-3 mt-2" data-group-header="imagens">
        <h5 class="text-muted text-uppercase font-weight-bold" style="letter-spacing: 1px; font-size: 0.9rem;">
            <i class="fas fa-folder-open mr-1"></i> Arquivos &amp; Imagens
        </h5>
        <hr class="mt-0">
    </div>

    <div class="col-lg-3 col-md-4 col-sm-6 mb-4 tool-card-container" data-tool-card data-category="imagens" data-keywords="pdf para imagens extrair paginas png jpg webp">
        <a href="{{ route('ferramentas.imagem.pdf_para_imagens') }}" class="tool-link">
            <div class="card shadow-sm tool-card h-100">
                <div class="card-body text-center p-4">
                    <div class="tool-icon-wrapper"><i class="fas fa-file-export fa-3x text-danger"></i></div>
                    <h5 class="font-weight-bold mt-3 text-dark">PDF para Imagens</h5>
                    <p class="text-muted small mb-0">Extraia as páginas de PDFs como imagens.</p>
                </div>
            </div>
        </a>
        <x-tool-favorite-button tool-key="ferramentas.imagem.pdf_para_imagens" :favorited="in_array('ferramentas.imagem.pdf_para_imagens', $favoritos, true)" />
    </div>

    <div class="col-lg-3 col-md-4 col-sm-6 mb-4 tool-card-container" data-tool-card data-category="imagens" data-keywords="comprimir imagens reduzir tamanho qualidade lote">
        <a href="{{ route('ferramentas.imagem.comprimir') }}" class="tool-link">
            <div class="card shadow-sm tool-card h-100">
                <div class="card-body text-center p-4">
                    <div class="tool-icon-wrapper"><i class="fas fa-compress text-success fa-3x"></i></div>
                    <h5 class="font-weight-bold mt-3 text-dark">Comprimir Imagens</h5>
                    <p class="text-muted small mb-0">Reduza o tamanho em MB das imagens sem perder qualidade.</p>
                </div>
            </div>
        </a>
        <x-tool-favorite-button tool-key="ferramentas.imagem.comprimir" :favorited="in_array('ferramentas.imagem.comprimir', $favoritos, true)" />
    </div>

    <div class="col-lg-3 col-md-4 col-sm-6 mb-4 tool-card-container" data-tool-card data-category="imagens" data-keywords="redimensionar imagens largura altura pixels">
        <a href="{{ route('ferramentas.imagem.redimensionar') }}" class="tool-link">
            <div class="card shadow-sm tool-card h-100">
                <div class="card-body text-center p-4">
                    <div class="tool-icon-wrapper"><i class="fas fa-expand-arrows-alt fa-3x text-info"></i></div>
                    <h5 class="font-weight-bold mt-3 text-dark">Redimensionar Imagens</h5>
                    <p class="text-muted small mb-0">Ajuste a largura e a altura de uma imagem.</p>
                </div>
            </div>
        </a>
        <x-tool-favorite-button tool-key="ferramentas.imagem.redimensionar" :favorited="in_array('ferramentas.imagem.redimensionar', $favoritos, true)" />
    </div>

    <div class="col-lg-3 col-md-4 col-sm-6 mb-4 tool-card-container" data-tool-card data-category="imagens" data-keywords="conversor imagens converter jpg png webp gif bmp avif">
        <a href="{{ route('ferramentas.imagem.conversor_imagem') }}" class="tool-link">
            <div class="card shadow-sm tool-card h-100">
                <div class="card-body text-center p-4">
                    <div class="tool-icon-wrapper"><i class="fas fa-file-image fa-3x text-warning"></i></div>
                    <h5 class="font-weight-bold mt-3 text-dark">Conversor de Imagens</h5>
                    <p class="text-muted small mb-0">Converta imagens entre diferentes formatos.</p>
                </div>
            </div>
        </a>
        <x-tool-favorite-button tool-key="ferramentas.imagem.conversor_imagem" :favorited="in_array('ferramentas.imagem.conversor_imagem', $favoritos, true)" />
    </div>

    {{-- ==========================================
         GRUPO 2: PDFs
       ========================================== --}}
    <div class="col-12 mb-3 mt-4" data-group-header="pdf">
        <h5 class="text-muted text-uppercase font-weight-bold" style="letter-spacing: 1px; font-size: 0.9rem;">
            <i class="fas fa-file-pdf mr-1"></i> Documentos PDF
        </h5>
        <hr class="mt-0">
    </div>

    <div class="col-lg-3 col-md-4 col-sm-6 mb-4 tool-card-container" data-tool-card data-category="pdf" data-keywords="imagens para pdf reunir fotos">
        <a href="{{ route('ferramentas.pdf.imagens_para_pdf') }}" class="tool-link">
            <div class="card shadow-sm tool-card h-100">
                <div class="card-body text-center p-4">
                    <div class="tool-icon-wrapper"><i class="fas fa-file-image fa-3x text-danger"></i></div>
                    <h5 class="font-weight-bold mt-3 text-dark">Imagens para PDF</h5>
                    <p class="text-muted small mb-0">Reúna várias imagens em um documento PDF.</p>
                </div>
            </div>
        </a>
        <x-tool-favorite-button tool-key="ferramentas.pdf.imagens_para_pdf" :favorited="in_array('ferramentas.pdf.imagens_para_pdf', $favoritos, true)" />
    </div>

    <div class="col-lg-3 col-md-4 col-sm-6 mb-4 tool-card-container" data-tool-card data-category="pdf" data-keywords="juntar pdfs unir combinar">
        <a href="{{ route('ferramentas.pdf.juntar') }}" class="tool-link">
            <div class="card shadow-sm tool-card h-100">
                <div class="card-body text-center p-4">
                    <div class="tool-icon-wrapper"><i class="fas fa-object-ungroup fa-3x text-danger"></i></div>
                    <h5 class="font-weight-bold mt-3 text-dark">Juntar PDFs</h5>
                    <p class="text-muted small mb-0">Una vários arquivos PDF em um único documento.</p>
                </div>
            </div>
        </a>
        <x-tool-favorite-button tool-key="ferramentas.pdf.juntar" :favorited="in_array('ferramentas.pdf.juntar', $favoritos, true)" />
    </div>

    <div class="col-lg-3 col-md-4 col-sm-6 mb-4 tool-card-container" data-tool-card data-category="pdf" data-keywords="comprimir pdfs reduzir tamanho">
        <a href="{{ route('ferramentas.pdf.comprimirpdf') }}" class="tool-link">
            <div class="card shadow-sm tool-card h-100">
                <div class="card-body text-center p-4">
                    <div class="tool-icon-wrapper"><i class="fas fa-compress text-danger fa-3x"></i></div>
                    <h5 class="font-weight-bold mt-3 text-dark">Comprimir PDFs</h5>
                    <p class="text-muted small mb-0">Reduza o tamanho em MB dos arquivos PDF sem perder qualidade.</p>
                </div>
            </div>
        </a>
        <x-tool-favorite-button tool-key="ferramentas.pdf.comprimirpdf" :favorited="in_array('ferramentas.pdf.comprimirpdf', $favoritos, true)" />
    </div>

    {{-- ==========================================
         GRUPO 3: TEXTO & LISTAS
       ========================================== --}}
    <div class="col-12 mb-3 mt-4" data-group-header="texto">
        <h5 class="text-muted text-uppercase font-weight-bold" style="letter-spacing: 1px; font-size: 0.9rem;">
            <i class="fas fa-font mr-1"></i> Texto &amp; Listas
        </h5>
        <hr class="mt-0">
    </div>

    <div class="col-lg-3 col-md-4 col-sm-6 mb-4 tool-card-container" data-tool-card data-category="texto" data-keywords="comparador listas cruzar intersecoes diferencas">
        <a href="{{ route('ferramentas.texto.comparador') }}" class="tool-link">
            <div class="card shadow-sm tool-card h-100">
                <div class="card-body text-center p-4">
                    <div class="tool-icon-wrapper"><i class="fas fa-not-equal fa-3x text-primary"></i></div>
                    <h5 class="font-weight-bold mt-3 text-dark">Comparador de Listas</h5>
                    <p class="text-muted small mb-0">Cruze duas listas para encontrar interseções ou diferenças.</p>
                </div>
            </div>
        </a>
        <x-tool-favorite-button tool-key="ferramentas.texto.comparador" :favorited="in_array('ferramentas.texto.comparador', $favoritos, true)" />
    </div>

    <div class="col-lg-3 col-md-4 col-sm-6 mb-4 tool-card-container" data-tool-card data-category="texto" data-keywords="limpar caracteres extrair numeros texto">
        <a href="{{ route('ferramentas.texto.limpador') }}" class="tool-link">
            <div class="card shadow-sm tool-card h-100">
                <div class="card-body text-center p-4">
                    <div class="tool-icon-wrapper"><i class="fas fa-broom fa-3x text-success"></i></div>
                    <h5 class="font-weight-bold mt-3 text-dark">Limpar Caracteres e Extrair Números</h5>
                    <p class="text-muted small mb-0">Remova caracteres especiais ou extraia apenas números de um texto.</p>
                </div>
            </div>
        </a>
        <x-tool-favorite-button tool-key="ferramentas.texto.limpador" :favorited="in_array('ferramentas.texto.limpador', $favoritos, true)" />
    </div>

    <div class="col-lg-3 col-md-4 col-sm-6 mb-4 tool-card-container" data-tool-card data-category="texto" data-keywords="remover linhas duplicadas repetidos unicos">
        <a href="{{ route('ferramentas.texto.duplicatas') }}" class="tool-link">
            <div class="card shadow-sm tool-card h-100">
                <div class="card-body text-center p-4">
                    <div class="tool-icon-wrapper"><i class="fas fa-copy fa-3x text-danger"></i></div>
                    <h5 class="font-weight-bold mt-3 text-dark">Remover Linhas Duplicadas</h5>
                    <p class="text-muted small mb-0">Analise um .txt para extrair valores únicos e separar os repetidos.</p>
                </div>
            </div>
        </a>
        <x-tool-favorite-button tool-key="ferramentas.texto.duplicatas" :favorited="in_array('ferramentas.texto.duplicatas', $favoritos, true)" />
    </div>

    <div class="col-lg-3 col-md-4 col-sm-6 mb-4 tool-card-container" data-tool-card data-category="texto" data-keywords="dividir lista grupos separar blocos">
        <a href="{{ route('ferramentas.texto.separador') }}" class="tool-link">
            <div class="card shadow-sm tool-card h-100">
                <div class="card-body text-center p-4">
                    <div class="tool-icon-wrapper"><i class="fas fa-list-ol fa-3x text-warning"></i></div>
                    <h5 class="font-weight-bold mt-3 text-dark">Dividir Lista em Grupos</h5>
                    <p class="text-muted small mb-0">Divida uma lista gigante em blocos menores com um clique.</p>
                </div>
            </div>
        </a>
        <x-tool-favorite-button tool-key="ferramentas.texto.separador" :favorited="in_array('ferramentas.texto.separador', $favoritos, true)" />
    </div>

    <div class="col-lg-3 col-md-4 col-sm-6 mb-4 tool-card-container" data-tool-card data-category="texto" data-keywords="formatar texto espacamento maiusculas minusculas titulo">
        <a href="{{ route('ferramentas.texto.formatador') }}" class="tool-link">
            <div class="card shadow-sm tool-card h-100">
                <div class="card-body text-center p-4">
                    <div class="tool-icon-wrapper"><i class="fas fa-font fa-3x text-info"></i></div>
                    <h5 class="font-weight-bold mt-3 text-dark">Formatar Texto e Espaçamento</h5>
                    <p class="text-muted small mb-0">Formate textos em maiúsculas, minúsculas ou título.</p>
                </div>
            </div>
        </a>
        <x-tool-favorite-button tool-key="ferramentas.texto.formatador" :favorited="in_array('ferramentas.texto.formatador', $favoritos, true)" />
    </div>

    {{-- ==========================================
         GRUPO 4: EXCEL E PLANILHAS (Em Breve)
       ========================================== --}}
    <div class="col-12 mb-3 mt-4" data-group-header="planilhas">
        <h5 class="text-muted text-uppercase font-weight-bold" style="letter-spacing: 1px; font-size: 0.9rem;">
            <i class="fas fa-file-excel mr-1"></i> Excel &amp; Planilhas
        </h5>
        <hr class="mt-0">
    </div>

    <div class="col-lg-3 col-md-4 col-sm-6 mb-4 tool-card-container" data-tool-card data-category="planilhas" data-keywords="unir planilhas excel cruzar cpf matricula em breve">
        <div class="card tool-card card-disabled h-100">
            <div class="card-body text-center p-4">
                <div class="tool-icon-wrapper"><i class="fas fa-link fa-3x text-success"></i></div>
                <h5 class="font-weight-bold mt-3 text-dark">Unir Planilhas (EM BREVE)</h5>
                <p class="text-muted small mb-0">Cruze planilhas ou extraia alunos faltosos usando chaves (CPF/Matrícula).</p>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-4 col-sm-6 mb-4 tool-card-container" data-tool-card data-category="planilhas" data-keywords="divisor linhas planilhas excel em breve">
        <div class="card tool-card card-disabled h-100">
            <div class="card-body text-center p-4">
                <div class="tool-icon-wrapper"><i class="fas fa-cut fa-3x text-success"></i></div>
                <h5 class="font-weight-bold mt-3 text-dark">Divisor XLSX (EM BREVE)</h5>
                <p class="text-muted small mb-0">Quebre um ficheiro Excel gigante em vários ficheiros mais pequenos.</p>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-4 col-sm-6 mb-4 tool-card-container" data-tool-card data-category="planilhas" data-keywords="separador colunas planilhas turma curso em breve">
        <div class="card tool-card card-disabled h-100">
            <div class="card-body text-center p-4">
                <div class="tool-icon-wrapper"><i class="fas fa-users fa-3x text-success"></i></div>
                <h5 class="font-weight-bold mt-3 text-dark">Separador XLSX (EM BREVE)</h5>
                <p class="text-muted small mb-0">Separe um relatório de matrículas em várias planilhas por Turma/Curso.</p>
            </div>
        </div>
    </div>

    {{-- ==========================================
         GRUPO 5: UTILITÁRIOS
       ========================================== --}}
    <div class="col-12 mb-3 mt-4" data-group-header="utilitarios">
        <h5 class="text-muted text-uppercase font-weight-bold" style="letter-spacing: 1px; font-size: 0.9rem;">
            <i class="fas fa-tools mr-1"></i> Utilitários
        </h5>
        <hr class="mt-0">
    </div>

    <div class="col-lg-3 col-md-4 col-sm-6 mb-4 tool-card-container" data-tool-card data-category="utilitarios" data-keywords="hash md5 sha256 integridade arquivo">
        <a href="{{ route('ferramentas.utilitarios.hash') }}" class="tool-link">
            <div class="card shadow-sm tool-card h-100">
                <div class="card-body text-center p-4">
                    <div class="tool-icon-wrapper"><i class="fas fa-fingerprint fa-3x text-secondary"></i></div>
                    <h5 class="font-weight-bold mt-3 text-dark">Calculadora Hash</h5>
                    <p class="text-muted small mb-0">Calcule os hashes MD5 e SHA-256 de arquivos enviados.</p>
                </div>
            </div>
        </a>
        <x-tool-favorite-button tool-key="ferramentas.utilitarios.hash" :favorited="in_array('ferramentas.utilitarios.hash', $favoritos, true)" />
    </div>

    <div class="col-lg-3 col-md-4 col-sm-6 mb-4 tool-card-container" data-tool-card data-category="utilitarios" data-keywords="qr code qrcode link url png svg">
        <a href="{{ route('ferramentas.utilitarios.qrcode') }}" class="tool-link">
            <div class="card tool-card card h-100">
                <div class="card-body text-center p-4">
                    <div class="tool-icon-wrapper"><i class="fas fa-qrcode fa-3x text-dark"></i></div>
                    <h5 class="font-weight-bold mt-3 text-dark">QR Code</h5>
                    <p class="text-muted small mb-0">Gere QR Codes para URLs, textos, contatos e muito mais.</p>
                </div>
            </div>
        </a>
        <x-tool-favorite-button tool-key="ferramentas.utilitarios.qrcode" :favorited="in_array('ferramentas.utilitarios.qrcode', $favoritos, true)" />
    </div>

    <div class="col-lg-3 col-md-4 col-sm-6 mb-4 tool-card-container" data-tool-card data-category="utilitarios" data-keywords="compactar zip arquivo arquivos">
        <a href="{{ route('ferramentas.utilitarios.compactar_zip') }}" class="tool-link">
            <div class="card shadow-sm tool-card h-100">
                <div class="card-body text-center p-4">
                    <div class="tool-icon-wrapper"><i class="fas fa-file-archive fa-3x text-primary"></i></div>
                    <h5 class="font-weight-bold mt-3 text-dark">Compactar em ZIP</h5>
                    <p class="text-muted small mb-0">Reúna até 20 arquivos em um único ZIP.</p>
                </div>
            </div>
        </a>
        <x-tool-favorite-button tool-key="ferramentas.utilitarios.compactar_zip" :favorited="in_array('ferramentas.utilitarios.compactar_zip', $favoritos, true)" />
    </div>

    <div class="col-lg-3 col-md-4 col-sm-6 mb-4 tool-card-container" data-tool-card data-category="utilitarios" data-keywords="renomeador arquivos lote prefixo sequencial">
        <a href="{{ route('ferramentas.utilitarios.renomeador') }}" class="tool-link">
            <div class="card shadow-sm tool-card h-100">
                <div class="card-body text-center p-4">
                    <div class="tool-icon-wrapper"><i class="fas fa-edit fa-3x text-primary"></i></div>
                    <h5 class="font-weight-bold mt-3 text-dark">Renomeador em massa</h5>
                    <p class="text-muted small mb-0">Renomeie cópias de arquivos com prefixo e numeração sequencial.</p>
                </div>
            </div>
        </a>
        <x-tool-favorite-button tool-key="ferramentas.utilitarios.renomeador" :favorited="in_array('ferramentas.utilitarios.renomeador', $favoritos, true)" />
    </div>

    <div class="col-lg-3 col-md-4 col-sm-6 mb-4 tool-card-container" data-tool-card data-category="utilitarios" data-keywords="organizador arquivos pastas extensão">
        <a href="{{ route('ferramentas.utilitarios.organizador') }}" class="tool-link">
            <div class="card shadow-sm tool-card h-100">
                <div class="card-body text-center p-4">
                    <div class="tool-icon-wrapper"><i class="fas fa-folder-open fa-3x text-warning"></i></div>
                    <h5 class="font-weight-bold mt-3 text-dark">Organizador de arquivos</h5>
                    <p class="text-muted small mb-0">Organize cópias dos arquivos em pastas por extensão.</p>
                </div>
            </div>
        </a>
        <x-tool-favorite-button tool-key="ferramentas.utilitarios.organizador" :favorited="in_array('ferramentas.utilitarios.organizador', $favoritos, true)" />
    </div>

    <div class="col-12 d-none" id="tool-empty-state">
        <div class="card shadow-sm">
            <div class="card-body text-center py-5">
                <i class="fas fa-search fa-3x text-muted mb-3"></i>
                <h5 class="font-weight-bold">Nenhuma ferramenta encontrada</h5>
                <p class="text-muted mb-3">Tente outro termo de busca ou volte para todas as categorias.</p>
                <button type="button" id="tool-reset-filters" class="btn btn-outline-primary btn-sm">
                    Limpar filtros
                </button>
            </div>
        </div>
    </div>
</div>
@stop

@section('js')
<script>
    (() => {
        const searchForm = document.getElementById('home-tool-search-form');
        const searchInput = document.getElementById('tool-search-input');
        const countIndicator = document.getElementById('tool-count-indicator');
        const categoryButtons = Array.from(document.querySelectorAll('#category-pills [data-category]'));
        const toolCards = Array.from(document.querySelectorAll('#tools-catalog [data-tool-card]'));
        const groupHeaders = Array.from(document.querySelectorAll('#tools-catalog [data-group-header]'));
        const favoritesSection = document.getElementById('favorites-section');
        const emptyState = document.getElementById('tool-empty-state');
        const resetButton = document.getElementById('tool-reset-filters');

        if (!searchInput || !countIndicator || !toolCards.length) {
            return;
        }

        const totalTools = toolCards.length;
        let activeCategory = 'all';

        const normalizar = (texto) => (texto || '')
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .toLowerCase()
            .trim();

        const indexedCards = toolCards.map((card) => {
            const title = card.querySelector('h5')?.textContent || '';
            const description = card.querySelector('p')?.textContent || '';
            const keywords = card.dataset.keywords || '';

            return {
                element: card,
                category: card.dataset.category || '',
                searchText: normalizar(`${title} ${description} ${keywords}`),
            };
        });

        const updateCategoryPills = () => {
            categoryButtons.forEach((button) => {
                const isSelected = button.dataset.category === activeCategory;
                button.classList.toggle('active', isSelected);
                button.classList.toggle('btn-primary', isSelected);
                button.classList.toggle('btn-outline-secondary', !isSelected);
            });
        };

        const applyFilters = () => {
            const query = normalizar(searchInput.value);
            const visibleByCategory = {};
            let visibleCount = 0;

            indexedCards.forEach(({ element, category, searchText }) => {
                const matchesCategory = activeCategory === 'all' || category === activeCategory;
                const matchesQuery = query === '' || searchText.includes(query);
                const visible = matchesCategory && matchesQuery;

                element.classList.toggle('d-none', !visible);
                if (visible) {
                    visibleCount++;
                    visibleByCategory[category] = (visibleByCategory[category] || 0) + 1;
                }
            });

            groupHeaders.forEach((header) => {
                const category = header.dataset.groupHeader;
                header.classList.toggle('d-none', (visibleByCategory[category] || 0) === 0);
            });

            if (favoritesSection) {
                favoritesSection.classList.toggle('d-none', query !== '' || activeCategory !== 'all');
            }

            if (emptyState) {
                emptyState.classList.toggle('d-none', visibleCount > 0);
            }

            countIndicator.textContent = (query === '' && activeCategory === 'all')
                ? `Exibindo todas as ${totalTools} ferramentas disponíveis`
                : `Exibindo ${visibleCount} de ${totalTools} ferramentas`;
        };

        const clearFilters = () => {
            searchInput.value = '';
            activeCategory = 'all';
            updateCategoryPills();
            applyFilters();
        };

        applyFilters();

        searchForm?.addEventListener('submit', (event) => {
            event.preventDefault();
            applyFilters();
        });

        searchInput.addEventListener('input', applyFilters);

        categoryButtons.forEach((button) => {
            button.addEventListener('click', () => {
                activeCategory = button.dataset.category || 'all';
                updateCategoryPills();
                applyFilters();
            });
        });

        resetButton?.addEventListener('click', () => {
            clearFilters();
            searchInput.focus();
        });

        document.addEventListener('keydown', (event) => {
            const target = event.target;
            const isEditable = target instanceof HTMLElement && (
                target.tagName === 'INPUT' ||
                target.tagName === 'TEXTAREA' ||
                target.tagName === 'SELECT' ||
                target.isContentEditable
            );

            if (event.key === '/' && !isEditable && !event.ctrlKey && !event.metaKey && !event.altKey) {
                event.preventDefault();
                searchInput.focus();
                searchInput.select();
                return;
            }

            if (event.key === 'Escape') {
                if (searchInput.value !== '' || activeCategory !== 'all') {
                    clearFilters();
                }
                if (document.activeElement === searchInput) {
                    searchInput.blur();
                }
            }
        });
    })();
</script>
@stop
