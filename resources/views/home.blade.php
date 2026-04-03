@extends('adminlte::page')

@section('title', 'Caixa de Ferramentas')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="font-weight-bold text-dark"><i class="fas fa-toolbox text-primary mr-2"></i> Caixa de Ferramentas</h1>
            <p class="text-muted mt-1">Bem-vindo(a)! Escolha uma ferramenta para começar a processar.</p>
        </div>
    </div>
@stop

@section('content')
<style>
    /* O CSS que dá a "alma" de aplicação Desktop ao menu */
    .tool-card {
        border-radius: 12px;
        transition: all 0.2s ease-in-out;
        border: 2px solid transparent;
        background-color: #ffffff;
    }
    
    .tool-card:hover {
        transform: translateY(-5px); /* Dá um pulinho */
        border-color: #0067c0; /* O azul de destaque do seu script Python! */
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
    
    /* Estilo para os cartões desativados (Em Breve) */
    .card-disabled {
        opacity: 0.5;
        cursor: not-allowed;
        border: 2px dashed #ccc;
    }
    .card-disabled:hover {
        transform: none;
        border-color: #ccc;
        box-shadow: none !important;
    }
</style>

<div class="row">

    {{-- ==========================================
         GRUPO 1: IMAGENS
       ========================================== --}}
    <div class="col-12 mb-3 mt-2">
        <h5 class="text-muted text-uppercase font-weight-bold" style="letter-spacing: 1px; font-size: 0.9rem;">
            <i class="fas fa-image mr-1"></i> Imagens
        </h5>
        <hr class="mt-0">
    </div>

    <div class="col-md-4 col-sm-6 mb-4">
        <a href="{{ route('ferramentas.imagem.pdf_para_imagens') }}" class="tool-link">
            <div class="card shadow-sm tool-card h-100">
                <div class="card-body text-center p-4">
                    <div class="tool-icon-wrapper"><i class="fas fa-file-export fa-3x text-danger"></i></div>
                    <h5 class="font-weight-bold mt-3 text-dark">PDF para Imagens</h5>
                    <p class="text-muted small mb-0">Extraia todas as páginas de ficheiros PDF e converta para JPG, PNG ou WEBP em lote.</p>
                </div>
            </div>
        </a>
    </div>

    <div class="col-md-4 col-sm-6 mb-4">
        <a href="#" class="tool-link">
            <div class="card shadow-sm tool-card h-100">
                <div class="card-body text-center p-4">
                    <div class="tool-icon-wrapper"><i class="fas fa-compress-arrows-alt fa-3x text-primary"></i></div>
                    <h5 class="font-weight-bold mt-3 text-dark">Redimensionar</h5>
                    <p class="text-muted small mb-0">Altere a resolução (largura e altura) de várias imagens ao mesmo tempo.</p>
                </div>
            </div>
        </a>
    </div>

    <div class="col-md-4 col-sm-6 mb-4">
        <a href="#" class="tool-link">
            <div class="card shadow-sm tool-card h-100">
                <div class="card-body text-center p-4">
                    <div class="tool-icon-wrapper"><i class="fas fa-weight-hanging fa-3x text-success"></i></div>
                    <h5 class="font-weight-bold mt-3 text-dark">Comprimir</h5>
                    <p class="text-muted small mb-0">Reduza o tamanho (MB) das suas imagens sem perder qualidade visual.</p>
                </div>
            </div>
        </a>
    </div>


    {{-- ==========================================
         GRUPO 2: PDFs
       ========================================== --}}
    <div class="col-12 mb-3 mt-4">
        <h5 class="text-muted text-uppercase font-weight-bold" style="letter-spacing: 1px; font-size: 0.9rem;">
            <i class="fas fa-file-pdf mr-1"></i> Ferramentas de PDF
        </h5>
        <hr class="mt-0">
    </div>

    <div class="col-md-4 col-sm-6 mb-4">
        <a href="#" class="tool-link">
            <div class="card shadow-sm tool-card h-100">
                <div class="card-body text-center p-4">
                    <div class="tool-icon-wrapper"><i class="fas fa-cut fa-3x text-warning"></i></div>
                    <h5 class="font-weight-bold mt-3 text-dark">Separar PDF</h5>
                    <p class="text-muted small mb-0">Divida um PDF grande em ficheiros mais pequenos ou extraia páginas específicas.</p>
                </div>
            </div>
        </a>
    </div>

    <div class="col-md-4 col-sm-6 mb-4">
        <a href="#" class="tool-link">
            <div class="card shadow-sm tool-card h-100">
                <div class="card-body text-center p-4">
                    <div class="tool-icon-wrapper"><i class="fas fa-object-group fa-3x text-info"></i></div>
                    <h5 class="font-weight-bold mt-3 text-dark">Juntar PDFs</h5>
                    <p class="text-muted small mb-0">Combine vários ficheiros PDF num único documento de forma rápida.</p>
                </div>
            </div>
        </a>
    </div>


    {{-- ==========================================
         GRUPO 3: TEXTO & LISTAS
       ========================================== --}}
    <div class="col-12 mb-3 mt-4">
        <h5 class="text-muted text-uppercase font-weight-bold" style="letter-spacing: 1px; font-size: 0.9rem;">
            <i class="fas fa-font mr-1"></i> Texto & Listas
        </h5>
        <hr class="mt-0">
    </div>

    <div class="col-md-4 col-sm-6 mb-4">
        <a href="#" class="tool-link">
            <div class="card shadow-sm tool-card h-100">
                <div class="card-body text-center p-4">
                    <div class="tool-icon-wrapper"><i class="fas fa-not-equal fa-3x text-primary"></i></div>
                    <h5 class="font-weight-bold mt-3 text-dark">Comparar Listas</h5>
                    <p class="text-muted small mb-0">Cruze duas listas (ex: A e B) para encontrar diferenças ou intersecções.</p>
                </div>
            </div>
        </a>
    </div>

    <div class="col-md-4 col-sm-6 mb-4">
        <a href="#" class="tool-link">
            <div class="card shadow-sm tool-card h-100">
                <div class="card-body text-center p-4">
                    <div class="tool-icon-wrapper"><i class="fas fa-broom fa-3x text-success"></i></div>
                    <h5 class="font-weight-bold mt-3 text-dark">Limpador de Caracteres</h5>
                    <p class="text-muted small mb-0">Remova caracteres especiais, espaços extras ou extraia apenas os números.</p>
                </div>
            </div>
        </a>
    </div>

    <div class="col-md-4 col-sm-6 mb-4">
        <a href="#" class="tool-link">
            <div class="card shadow-sm tool-card h-100">
                <div class="card-body text-center p-4">
                    <div class="tool-icon-wrapper"><i class="fas fa-copy fa-3x text-danger"></i></div>
                    <h5 class="font-weight-bold mt-3 text-dark">Detector de Duplicatas</h5>
                    <p class="text-muted small mb-0">Analise um ficheiro .txt para extrair valores únicos e separar os repetidos.</p>
                </div>
            </div>
        </a>
    </div>

    <div class="col-md-4 col-sm-6 mb-4">
        <a href="#" class="tool-link">
            <div class="card shadow-sm tool-card h-100">
                <div class="card-body text-center p-4">
                    <div class="tool-icon-wrapper"><i class="fas fa-list-ol fa-3x text-warning"></i></div>
                    <h5 class="font-weight-bold mt-3 text-dark">Separador de Listas</h5>
                    <p class="text-muted small mb-0">Divida uma lista gigante em blocos menores para facilitar o processamento.</p>
                </div>
            </div>
        </a>
    </div>


    {{-- ==========================================
         GRUPO 4: UTILITÁRIOS (Em Breve)
       ========================================== --}}
    <div class="col-12 mb-3 mt-4">
        <h5 class="text-muted text-uppercase font-weight-bold" style="letter-spacing: 1px; font-size: 0.9rem;">
            <i class="fas fa-tools mr-1"></i> Utilitários Adicionais
        </h5>
        <hr class="mt-0">
    </div>

    <div class="col-md-4 col-sm-6 mb-4">
        <div class="card tool-card card-disabled h-100">
            <div class="card-body text-center p-4">
                <div class="tool-icon-wrapper"><i class="fas fa-fingerprint fa-3x text-secondary"></i></div>
                <h5 class="font-weight-bold mt-3 text-dark">Calculadora Hash</h5>
                <p class="text-muted small mb-0">Gere e valide as assinaturas MD5 e SHA256 de ficheiros garantindo a integridade.</p>
                <span class="badge badge-warning mt-3 px-3 py-2">Em Construção</span>
            </div>
        </div>
    </div>

    <div class="col-md-4 col-sm-6 mb-4">
        <div class="card tool-card card-disabled h-100">
            <div class="card-body text-center p-4">
                <div class="tool-icon-wrapper"><i class="fas fa-file-excel fa-3x text-success"></i></div>
                <h5 class="font-weight-bold mt-3 text-dark">Unir Planilhas (Excel)</h5>
                <p class="text-muted small mb-0">Cruze planilhas, extraia alunos faltosos e faça uniões usando Pandas.</p>
                <span class="badge badge-warning mt-3 px-3 py-2">Em Construção</span>
            </div>
        </div>
    </div>

    <div class="col-md-4 col-sm-6 mb-4">
        <div class="card tool-card card-disabled h-100">
            <div class="card-body text-center p-4">
                <div class="tool-icon-wrapper"><i class="fas fa-qrcode fa-3x text-dark"></i></div>
                <h5 class="font-weight-bold mt-3 text-dark">Gerador QR Code</h5>
                <p class="text-muted small mb-0">Crie códigos QR instantâneos a partir de links, textos ou coordenadas.</p>
                <span class="badge badge-warning mt-3 px-3 py-2">Em Construção</span>
            </div>
        </div>
    </div>

</div>
@stop