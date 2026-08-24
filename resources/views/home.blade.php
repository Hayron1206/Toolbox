@extends('adminlte::page')

@section('title', 'Toolbox')

@section('content_header')
<br>
    <div class="d-flex justify-content-center align-items-center text-center">
        <div>
            <h1 class="font-weight-bold text-dark"><i class="fas fa-toolbox text-primary mr-2"></i><b>Toolbox</b></h1>
            <p class="text-muted mt-1">Bem-vindo(a)! O seu canivete suíço de processamento de dados.</p>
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
</style>

<div class="row">

    {{-- ==========================================
         GRUPO 1: ARQUIVOS & IMAGENS
       ========================================== --}}
    <div class="col-12 mb-3 mt-2">
        <h5 class="text-muted text-uppercase font-weight-bold" style="letter-spacing: 1px; font-size: 0.9rem;">
            <i class="fas fa-folder-open mr-1"></i> Arquivos & Imagens
        </h5>
        <hr class="mt-0">
    </div>

    <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
        <a href="{{ route('ferramentas.imagem.pdf_para_imagens') }}" class="tool-link">
            <div class="card shadow-sm tool-card h-100">
                <div class="card-body text-center p-4">
                    <div class="tool-icon-wrapper"><i class="fas fa-file-export fa-3x text-danger"></i></div>
                    <h5 class="font-weight-bold mt-3 text-dark">Conversor</h5>
                    <p class="text-muted small mb-0">Extraia páginas de PDF ou converta imagens em lote.</p>
                </div>
            </div>
        </a>
    </div>

    <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
        <a href="#" class="tool-link">
            <div class="card shadow-sm tool-card h-100">
                <div class="card-body text-center p-4">
                    <div class="tool-icon-wrapper"><i class="fas fa-compress text-success fa-3x"></i></div>
                    <h5 class="font-weight-bold mt-3 text-dark">Comprimir Imagens</h5>
                    <p class="text-muted small mb-0">Reduza o tamanho em MB das imagens sem perder qualidade.</p>
                </div>
            </div>
        </a>
    </div>

    <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
        <a href="#" class="tool-link">
            <div class="card shadow-sm tool-card h-100">
                <div class="card-body text-center p-4">
                    <div class="tool-icon-wrapper"><i class="fas fa-edit fa-3x text-primary"></i></div>
                    <h5 class="font-weight-bold mt-3 text-dark">Renomeador Lote</h5>
                    <p class="text-muted small mb-0">Renomeie e copie vários ficheiros sequencialmente (ex: 001, 002).</p>
                </div>
            </div>
        </a>
    </div>

    <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
        <a href="#" class="tool-link">
            <div class="card shadow-sm tool-card h-100">
                <div class="card-body text-center p-4">
                    <div class="tool-icon-wrapper"><i class="fas fa-sitemap fa-3x text-warning"></i></div>
                    <h5 class="font-weight-bold mt-3 text-dark">Organizador</h5>
                    <p class="text-muted small mb-0">Arrume ficheiros automaticamente em pastas por categoria ou extensão.</p>
                </div>
            </div>
        </a>
    </div>


    {{-- ==========================================
         GRUPO 2: PDFs
       ========================================== --}}
    <div class="col-12 mb-3 mt-4">
        <h5 class="text-muted text-uppercase font-weight-bold" style="letter-spacing: 1px; font-size: 0.9rem;">
            <i class="fas fa-file-pdf mr-1"></i> Documentos PDF
        </h5>
        <hr class="mt-0">
    </div>

    <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
        <a href="#" class="tool-link">
            <div class="card shadow-sm tool-card h-100">
                <div class="card-body text-center p-4">
                    <div class="tool-icon-wrapper"><i class="fas fa-object-ungroup fa-3x text-danger"></i></div>
                    <h5 class="font-weight-bold mt-3 text-dark">Juntar & Separar</h5>
                    <p class="text-muted small mb-0">Divida um PDF grande ou funda vários PDFs soltos num único ficheiro.</p>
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

    <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
        <a href="#" class="tool-link">
            <div class="card shadow-sm tool-card h-100">
                <div class="card-body text-center p-4">
                    <div class="tool-icon-wrapper"><i class="fas fa-not-equal fa-3x text-primary"></i></div>
                    <h5 class="font-weight-bold mt-3 text-dark">Comparar Listas</h5>
                    <p class="text-muted small mb-0">Cruze duas listas para encontrar interseções ou diferenças.</p>
                </div>
            </div>
        </a>
    </div>

    <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
        <a href="#" class="tool-link">
            <div class="card shadow-sm tool-card h-100">
                <div class="card-body text-center p-4">
                    <div class="tool-icon-wrapper"><i class="fas fa-broom fa-3x text-success"></i></div>
                    <h5 class="font-weight-bold mt-3 text-dark">Limpador</h5>
                    <p class="text-muted small mb-0">Remova caracteres especiais ou extraia apenas números de um texto.</p>
                </div>
            </div>
        </a>
    </div>

    <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
        <a href="#" class="tool-link">
            <div class="card shadow-sm tool-card h-100">
                <div class="card-body text-center p-4">
                    <div class="tool-icon-wrapper"><i class="fas fa-copy fa-3x text-danger"></i></div>
                    <h5 class="font-weight-bold mt-3 text-dark">Duplicatas</h5>
                    <p class="text-muted small mb-0">Analise um .txt para extrair valores únicos e separar os repetidos.</p>
                </div>
            </div>
        </a>
    </div>

    <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
        <a href="#" class="tool-link">
            <div class="card shadow-sm tool-card h-100">
                <div class="card-body text-center p-4">
                    <div class="tool-icon-wrapper"><i class="fas fa-list-ol fa-3x text-warning"></i></div>
                    <h5 class="font-weight-bold mt-3 text-dark">Separador Listas</h5>
                    <p class="text-muted small mb-0">Divida uma lista gigante em blocos menores com um clique.</p>
                </div>
            </div>
        </a>
    </div>


    {{-- ==========================================
         GRUPO 4: EXCEL E PLANILHAS (Em Breve)
       ========================================== --}}
    <div class="col-12 mb-3 mt-4">
        <h5 class="text-muted text-uppercase font-weight-bold" style="letter-spacing: 1px; font-size: 0.9rem;">
            <i class="fas fa-file-excel mr-1"></i> Excel & Planilhas
        </h5>
        <hr class="mt-0">
    </div>

    <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
        <div class="card tool-card card-disabled h-100">
            <div class="card-body text-center p-4">
                <div class="tool-icon-wrapper"><i class="fas fa-link fa-3x text-success"></i></div>
                <h5 class="font-weight-bold mt-3 text-dark">Unir Planilhas</h5>
                <p class="text-muted small mb-0">Cruze planilhas ou extraia alunos faltosos usando chaves (CPF/Matrícula).</p>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
        <div class="card tool-card card-disabled h-100">
            <div class="card-body text-center p-4">
                <div class="tool-icon-wrapper"><i class="fas fa-cut fa-3x text-success"></i></div>
                <h5 class="font-weight-bold mt-3 text-dark">Divisor (Linhas)</h5>
                <p class="text-muted small mb-0">Quebre um ficheiro Excel gigante em vários ficheiros mais pequenos.</p>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
        <div class="card tool-card card-disabled h-100">
            <div class="card-body text-center p-4">
                <div class="tool-icon-wrapper"><i class="fas fa-users fa-3x text-success"></i></div>
                <h5 class="font-weight-bold mt-3 text-dark">Separador (Colunas)</h5>
                <p class="text-muted small mb-0">Separe um relatório de matrículas em várias planilhas por Turma/Curso.</p>
            </div>
        </div>
    </div>


    {{-- ==========================================
         GRUPO 5: UTILITÁRIOS (Em Breve)
       ========================================== --}}
    <div class="col-12 mb-3 mt-4">
        <h5 class="text-muted text-uppercase font-weight-bold" style="letter-spacing: 1px; font-size: 0.9rem;">
            <i class="fas fa-tools mr-1"></i> Utilitários
        </h5>
        <hr class="mt-0">
    </div>

    

    <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
        <div class="card tool-cardhttp://toolbox.test/ferramentas/imagem/pdf-para-imagens h-100">
            <div class="card-body text-center p-4">
                <div class="tool-icon-wrapper"><i class="fas fa-fingerprint fa-3x text-secondary"></i></div>
                <h5 class="font-weight-bold mt-3 text-dark">Hash MD5/SHA256</h5>
                <p class="text-muted small mb-0">Valide a integridade de ficheiros comparando as suas assinaturas digitais.</p>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
        <a href="{{ route('ferramentas.utilitarios.qrcode') }}" class="tool-link">
            <div class="card tool-card h-100">
                <div class="card-body text-center p-4">
                    <div class="tool-icon-wrapper"><i class="fas fa-qrcode fa-3x text-dark"></i></div>
                    <h5 class="font-weight-bold mt-3 text-dark">QR Code</h5>
                    <p class="text-muted small mb-0">Gere códigos QR para links ou textos e descarregue a imagem.</p>
                </div>
            </div>
        </a>
    </div>

</div>
@stop