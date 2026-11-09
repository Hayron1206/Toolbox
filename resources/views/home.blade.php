@extends('adminlte::page')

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
</style>

<div class="row">
    @if (session('status'))
        <x-system-notification type="success" title="Favoritos" :message="session('status')" />
    @endif

    {{-- ==========================================
         GRUPO 1: ARQUIVOS & IMAGENS
       ========================================== --}}
    <div class="col-12 mb-3 mt-2">
        <h5 class="text-muted text-uppercase font-weight-bold" style="letter-spacing: 1px; font-size: 0.9rem;">
            <i class="fas fa-folder-open mr-1"></i> Arquivos & Imagens
        </h5>
        <hr class="mt-0">
    </div>

    <div class="col-lg-3 col-md-4 col-sm-6 mb-4 tool-card-container">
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

    <div class="col-lg-3 col-md-4 col-sm-6 mb-4 tool-card-container">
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

    <div class="col-lg-3 col-md-4 col-sm-6 mb-4 tool-card-container">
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

    <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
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
    <div class="col-12 mb-3 mt-4">
        <h5 class="text-muted text-uppercase font-weight-bold" style="letter-spacing: 1px; font-size: 0.9rem;">
            <i class="fas fa-file-pdf mr-1"></i> Documentos PDF
        </h5>
        <hr class="mt-0">
    </div>


    <div class="col-lg-3 col-md-4 col-sm-6 mb-4 tool-card-container">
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

    <div class="col-lg-3 col-md-4 col-sm-6 mb-4 tool-card-container">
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

    <div class="col-lg-3 col-md-4 col-sm-6 mb-4 tool-card-container">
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
    <div class="col-12 mb-3 mt-4">
        <h5 class="text-muted text-uppercase font-weight-bold" style="letter-spacing: 1px; font-size: 0.9rem;">
            <i class="fas fa-font mr-1"></i> Texto & Listas
        </h5>
        <hr class="mt-0">
    </div>

    <div class="col-lg-3 col-md-4 col-sm-6 mb-4 tool-card-container">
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

    <div class="col-lg-3 col-md-4 col-sm-6 mb-4 tool-card-container">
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

    <div class="col-lg-3 col-md-4 col-sm-6 mb-4 tool-card-container">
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

    <div class="col-lg-3 col-md-4 col-sm-6 mb-4 tool-card-container">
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

    <div class="col-lg-3 col-md-4 col-sm-6 mb-4 tool-card-container">
        <a href="{{ route('ferramentas.texto.formatador') }}" class="tool-link">
            <div class="card shadow-sm tool-card h-100">
                <div class="card-body text-center p-4">
                    <div class="tool-icon-wrapper"><i class="fas fa-font fa-3x text-info"></i></div>
                    <h5 class="font-weight-bold mt-3 text-dark">Converter Maiúsculas, Minúsculas e Título</h5>
                    <p class="text-muted small mb-0">Formate textos em maiúsculas, minúsculas ou título.</p>
                </div>
            </div>
        </a>
        <x-tool-favorite-button tool-key="ferramentas.texto.formatador" :favorited="in_array('ferramentas.texto.formatador', $favoritos, true)" />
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

    <div class="col-lg-3 col-md-4 col-sm-6 mb-4 tool-card-container">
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
        <div class="card tool-card card-disabled h-100">
            <div class="card-body text-center p-4">
                <div class="tool-icon-wrapper"><i class="fas fa-fingerprint fa-3x text-secondary"></i></div>
                <h5 class="font-weight-bold mt-3 text-dark">Hash MD5/SHA256</h5>
                <p class="text-muted small mb-0">Valide a integridade de ficheiros comparando as suas assinaturas digitais.</p>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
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

    <div class="col-lg-3 col-md-4 col-sm-6 mb-4 tool-card-container">
        <a href="{{ route('ferramentas.utilitarios.compactar_zip') }}" class="tool-link">
            <div class="card tool-card h-100">
                <div class="card-body text-center p-4">
                    <div class="tool-icon-wrapper"><i class="fas fa-file-archive fa-3x text-primary"></i></div>
                    <h5 class="font-weight-bold mt-3 text-dark">Compactar em ZIP</h5>
                    <p class="text-muted small mb-0">Reúna até 20 arquivos em um único ZIP.</p>
                </div>
            </div>
        </a>
        <x-tool-favorite-button tool-key="ferramentas.utilitarios.compactar_zip" :favorited="in_array('ferramentas.utilitarios.compactar_zip', $favoritos, true)" />
    </div>

    <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
        <div class="card tool-card card-disabled h-100">
            <div class="card-body text-center p-4">
                <div class="tool-icon-wrapper"><i class="fas fa-edit fa-3x text-primary"></i></div>
                <h5 class="font-weight-bold mt-3 text-dark">Renomeador em lote</h5>
                <p class="text-muted small mb-0">Renomeie e copie vários ficheiros sequencialmente (ex: 001, 002).</p>
            </div>
        </div>
    </div>

    

</div>
@stop

