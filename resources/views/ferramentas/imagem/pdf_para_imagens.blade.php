@extends('adminlte::page')

@section('title', 'PDF para Imagens')

@section('content_header')
    <div class="d-flex align-items-center mt-3 ml-3">
        <h1 class="mb-0"><i class="fas fa-file-export text-primary mr-2"></i> Converter PDF em Imagens</h1>
    </div>
    <p class="text-muted mt-2 ml-3">Extraia as páginas de um ou mais PDFs como imagens sem trancar a página.</p>
@stop

@section('content')
<style>
    /* Estilo focado apenas na área de upload, sem estragar o resto do site */
    .area-upload {
        border: 2px dashed #007bff;
        background-color: #f8f9fa;
        border-radius: 8px;
        padding: 40px 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    .area-upload:hover, .area-upload.dragover {
        background-color: #e9ecef;
        border-color: #0056b3;
    }
    .area-upload i {
        font-size: 3rem;
        color: #007bff;
        margin-bottom: 15px;
    }
    .opcoes-formato .btn {
        min-width: 100px;
    }
</style>

<div class="row">
    <div class="col-md-12">
        <div class="card card-primary card-outline shadow-sm">
            <div class="card-body">
                
                <form id="formPdf" action="{{ route('ferramentas.imagem.pdf_para_imagens.post') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    {{-- MENSAGEM DE ERRO (Escondida por padrão) --}}
                    <div id="mensagemErro" class="alert alert-danger" style="display: none;"></div>

                    {{-- 1. ÁREA DE UPLOAD (DRAG & DROP) --}}
                    <div class="form-group mb-4">
                        <label>1. Selecione os ficheiros PDF</label>
                        <div class="area-upload" id="areaUpload">
                            {{-- Repare no "multiple" e nos "[]" no name --}}
                            <input type="file" id="pdfs" name="pdfs[]" accept=".pdf" multiple hidden>
                            <i class="fas fa-cloud-upload-alt"></i>
                            <h5 class="text-dark font-weight-bold">Clique ou arraste os seus PDFs aqui</h5>
                            <p id="nomeFicheiro" class="text-muted mb-0">Nenhum ficheiro selecionado (Máx: 20MB por PDF)</p>
                        </div>
                    </div>

                    {{-- 2. FORMATO DE SAÍDA --}}
                    <div class="form-group mb-4">
                        <label>2. Formato de Saída</label>
                        <div class="opcoes-formato btn-group btn-group-toggle d-flex" data-toggle="buttons">
                            <label class="btn btn-outline-primary active">
                                <input type="radio" name="formato" value="jpg" checked> JPG
                            </label>
                            <label class="btn btn-outline-primary">
                                <input type="radio" name="formato" value="png"> PNG
                            </label>
                            <label class="btn btn-outline-primary">
                                <input type="radio" name="formato" value="webp"> WEBP
                            </label>
                        </div>
                        <small class="text-muted mt-2 d-block"><i class="fas fa-info-circle"></i> O JPG é mais leve, PNG tem mais qualidade, WEBP é super comprimido.</small>
                    </div>

                    {{-- 3. BOTÃO DE SUBMIT E LOADING --}}
                    <div class="form-group mt-5 text-center">
                        <button type="submit" id="btnSubmit" class="btn btn-primary btn-lg shadow-sm px-5">
                            <i class="fas fa-magic mr-2"></i> Converter Lote
                        </button>

                        <div id="areaLoading" style="display: none;">
                            <button class="btn btn-primary btn-lg px-5" type="button" disabled>
                                <span class="spinner-border spinner-border-sm mr-2" role="status" aria-hidden="true"></span>
                                A processar os seus PDFs...
                            </button>
                            <p class="text-success font-weight-bold mt-3"><i class="fas fa-cogs"></i> O Python está a trabalhar, por favor aguarde!</p>
                        </div>
                    </div>

                </form>

            </div>
        </div>
    </div>
</div>
@stop

@section('js')
<script>
    const areaUpload = document.getElementById('areaUpload');
    const inputPdf = document.getElementById('pdfs'); // <-- Corrigido para 'pdfs'
    const txtNomeFicheiro = document.getElementById('nomeFicheiro');
    const formPdf = document.getElementById('formPdf');
    const btnSubmit = document.getElementById('btnSubmit');
    const areaLoading = document.getElementById('areaLoading');
    const mensagemErro = document.getElementById('mensagemErro');

    // Clicar na área abre o explorador
    areaUpload.addEventListener('click', () => {
        inputPdf.click();
    });

    // Impede que o clique no próprio input dispare a área novamente
    inputPdf.addEventListener('click', (e) => {
        e.stopPropagation();
    });

    // Efeitos de Drag & Drop
    areaUpload.addEventListener('dragover', (e) => { 
        e.preventDefault(); 
        areaUpload.classList.add('dragover'); 
    });
    
    areaUpload.addEventListener('dragleave', () => {
        areaUpload.classList.remove('dragover');
    });
    
    areaUpload.addEventListener('drop', (e) => {
        e.preventDefault();
        areaUpload.classList.remove('dragover');
        if (e.dataTransfer.files.length > 0) {
            inputPdf.files = e.dataTransfer.files;
            atualizarInterface();
        }
    });

    inputPdf.addEventListener('change', atualizarInterface);

    // <-- A NOVA FUNÇÃO INTELIGENTE QUE CONTA OS FICHEIROS -->
    function atualizarInterface() {
        const numArquivos = inputPdf.files.length;
        
        if (numArquivos === 1) {
            txtNomeFicheiro.innerHTML = `<span class="text-success font-weight-bold"><i class="fas fa-check-circle"></i> ${inputPdf.files[0].name} pronto!</span>`;
        } else if (numArquivos > 1) {
            txtNomeFicheiro.innerHTML = `<span class="text-success font-weight-bold"><i class="fas fa-check-double"></i> ${numArquivos} PDFs selecionados!</span>`;
        } else {
            txtNomeFicheiro.innerHTML = 'Nenhum ficheiro selecionado (Máx: 20MB por PDF)';
        }
    }

    // =======================================================
    // A MAGIA DO FETCH (Envia em 2º plano e tira o Loading)
    // =======================================================
    formPdf.addEventListener('submit', async function(e) {
        e.preventDefault(); 
        
        if (inputPdf.files.length === 0) return;

        // Esconde botão, mostra loading
        btnSubmit.style.display = 'none';
        mensagemErro.style.display = 'none';
        areaLoading.style.display = 'block';

        const formData = new FormData(this);

        try {
            const response = await fetch(this.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            if (!response.ok) {
                // Tenta apanhar a mensagem de erro específica do Laravel, se houver
                const errorData = await response.json().catch(() => ({}));
                throw new Error(errorData.message || 'Ocorreu um erro no servidor. Verifique se o Python está configurado corretamente.');
            }

            // Descobre qual o nome do ficheiro que o Laravel mandou (.zip ou .jpg)
            let nomeFicheiroDescarregado = 'resultado.zip';
            const disposition = response.headers.get('Content-Disposition');
            if (disposition && disposition.includes('filename=')) {
                const matches = /filename[^;=\n]*=((['"]).*?\2|[^;\n]*)/.exec(disposition);
                if (matches != null && matches[1]) { 
                    nomeFicheiroDescarregado = matches[1].replace(/['"]/g, '');
                }
            }

            // Cria o ficheiro fantasma e faz o clique de download
            const blob = await response.blob();
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.style.display = 'none';
            a.href = url;
            a.download = nomeFicheiroDescarregado;
            document.body.appendChild(a);
            a.click();
            
            window.URL.revokeObjectURL(url);
            a.remove();

        } catch (error) {
            mensagemErro.textContent = error.message;
            mensagemErro.style.display = 'block';
        } finally {
            // SUCESSO OU ERRO: Restaura o botão e esconde o loading!
            areaLoading.style.display = 'none';
            btnSubmit.style.display = 'inline-block';
            
            // Opcional: Descomente as duas linhas abaixo se quiser limpar a caixa após baixar
            // inputPdf.value = '';
            // atualizarInterface();
        }
    });
</script>
@stop