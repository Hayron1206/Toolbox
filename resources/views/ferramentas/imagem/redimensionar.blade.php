@extends('adminlte::page')

@section('title', 'Redimensionar Imagem')

@section('content_header')
    <div class="d-flex align-items-center mt-3 ml-3">
        <h1 class="mb-0"><i class="fas fa-compress text-primary mr-2"></i> Redimensionar Imagem</h1>
    </div>
    <p class="text-muted mt-2 ml-3">Altere as dimensões de uma imagem mantendo o controle sobre o tamanho final.</p>
@stop

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card card-primary card-outline shadow-sm">
            <div class="card-header">
                <h3 class="card-title">Altere a largura e altura da sua imagem</h3>
            </div>

            <form action="{{ route('ferramentas.imagem.redimensionar.post') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="card-body p-4">

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="row h-100">
                        <div class="col-lg-7 mb-4 mb-lg-0 d-flex">
                            <div id="previewContainer" class="preview-container border rounded bg-light d-flex align-items-center justify-content-center overflow-hidden position-relative w-100">
                                <img id="previewImagem" class="img-fluid d-none" alt="Preview da imagem">
                                <div id="previewPlaceholder" class="text-center text-muted">
                                    <i class="fas fa-image fa-3x mb-2"></i>
                                    <div>Selecione uma imagem para visualizar o resultado</div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-5">
                            <div class="form-group">
                                <label for="imagem">Escolha uma Imagem (JPG, PNG, GIF, WEBP)</label>
                                <div class="custom-file">
                                    <input type="file" class="custom-file-input" id="imagem" name="imagem" accept="image/*" required>
                                    <label class="custom-file-label" for="imagem">Selecionar arquivo</label>
                                </div>
                                <small id="nomeArquivoSelecionado" class="form-text text-muted mt-2 d-none">Nenhum arquivo selecionado</small>
                            </div>

                            <div class="form-group">
                                <label for="largura">Largura</label>
                                <div class="input-group">
                                    <input type="number" class="form-control" id="largura" name="largura" min="10" value="1200" required>
                                    <div class="input-group-append">
                                        <span class="input-group-text">px</span>
                                    </div>
                                </div>
                                <input type="range" class="custom-range mt-2" id="larguraRange" min="10" max="5000" value="1200">
                            </div>

                            <div class="form-group">
                                <label for="altura">Altura</label>
                                <div class="input-group">
                                    <input type="number" class="form-control" id="altura" name="altura" min="10" value="900" required>
                                    <div class="input-group-append">
                                        <span class="input-group-text">px</span>
                                    </div>
                                </div>
                                <input type="range" class="custom-range mt-2" id="alturaRange" min="10" max="5000" value="900">
                            </div>

                            <div class="alert alert-light border mb-0">
                                <strong>Dimensão atual:</strong>
                                <span id="dimensaoAtual" class="text-primary font-weight-bold">1200 × 900 px</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-footer d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="fas fa-download mr-2"></i> Redimensionar e Baixar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@stop

@section('css')
<style>
    .preview-container {
        min-height: 520px;
        height: 520px;
        max-height: calc(100vh - 260px);
        width: 100%;
        background: linear-gradient(135deg, #f8f9fa 0%, #eef2f7 100%);
        padding: 16px;
        position: relative;
        flex: 1 1 auto;
    }

    #previewImagem {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
        border-radius: 10px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.08);
        background: #fff;
        width: auto;
        height: auto;
        display: block;
        transition: width 0.15s ease, height 0.15s ease;
    }

    .custom-range {
        width: 100%;
    }

    .custom-file-label::after {
        content: "\f093" !important;
        font-family: "Font Awesome 5 Free" !important;
        font-weight: 900 !important;
        background-color: #1f77d0 !important;
        color: #fff !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        width: 48px !important;
        min-width: 48px !important;
    }
</style>
@stop

@section('js')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const fileInput = document.getElementById('imagem');
        const previewImagem = document.getElementById('previewImagem');
        const previewPlaceholder = document.getElementById('previewPlaceholder');
        const larguraInput = document.getElementById('largura');
        const alturaInput = document.getElementById('altura');
        const larguraRange = document.getElementById('larguraRange');
        const alturaRange = document.getElementById('alturaRange');
        const dimensaoAtual = document.getElementById('dimensaoAtual');
        const nomeArquivoSelecionado = document.getElementById('nomeArquivoSelecionado');

        let dimensaoOriginal = { largura: 1200, altura: 900 };

        function atualizarPreview() {
            const largura = Math.max(10, Number(larguraInput.value) || 10);
            const altura = Math.max(10, Number(alturaInput.value) || 10);

            larguraInput.value = largura;
            alturaInput.value = altura;
            larguraRange.value = largura;
            alturaRange.value = altura;
            dimensaoAtual.textContent = `${largura} × ${altura} px`;

            if (previewImagem.src && previewImagem.src !== window.location.href) {
                const container = document.getElementById('previewContainer');
                const containerWidth = container.clientWidth - 32;
                const containerHeight = container.clientHeight - 32;

                const escalaX = containerWidth / largura;
                const escalaY = containerHeight / altura;
                const escala = Math.min(escalaX, escalaY, 1);

                previewImagem.style.width = `${Math.max(100, largura * escala)}px`;
                previewImagem.style.height = `${Math.max(100, altura * escala)}px`;
                previewImagem.style.maxWidth = '100%';
                previewImagem.style.maxHeight = '100%';
                previewImagem.style.display = 'block';
            }
        }

        function atualizarLimitesOriginais() {
            const maxLargura = Math.max(100, Math.min(5000, dimensaoOriginal.largura * 2));
            const maxAltura = Math.max(100, Math.min(5000, dimensaoOriginal.altura * 2));

            larguraInput.max = maxLargura;
            alturaInput.max = maxAltura;
            larguraRange.max = maxLargura;
            alturaRange.max = maxAltura;

            larguraInput.value = Math.min(Number(larguraInput.value || dimensaoOriginal.largura), maxLargura);
            alturaInput.value = Math.min(Number(alturaInput.value || dimensaoOriginal.altura), maxAltura);
            larguraRange.value = larguraInput.value;
            alturaRange.value = alturaInput.value;
        }

        function resetPreviewPadrao() {
            previewImagem.classList.add('d-none');
            previewPlaceholder.classList.remove('d-none');
            previewImagem.removeAttribute('src');
            dimensaoAtual.textContent = `${larguraInput.value || 1200} × ${alturaInput.value || 900} px`;
            nomeArquivoSelecionado.classList.add('d-none');
            nomeArquivoSelecionado.textContent = 'Nenhum arquivo selecionado';
        }

        if (fileInput) {
            fileInput.addEventListener('change', function () {
                const arquivo = this.files && this.files[0];
                if (!arquivo) {
                    resetPreviewPadrao();
                    return;
                }

                nomeArquivoSelecionado.textContent = `Arquivo selecionado: ${arquivo.name}`;
                nomeArquivoSelecionado.classList.remove('d-none');

                const leitor = new FileReader();
                leitor.onload = function (evento) {
                    const img = new Image();
                    img.onload = function () {
                        dimensaoOriginal = {
                            largura: img.naturalWidth,
                            altura: img.naturalHeight
                        };

                        previewImagem.src = evento.target.result;
                        previewImagem.classList.remove('d-none');
                        previewPlaceholder.classList.add('d-none');

                        larguraInput.value = img.naturalWidth;
                        alturaInput.value = img.naturalHeight;
                        atualizarLimitesOriginais();
                        atualizarPreview();
                    };
                    img.src = evento.target.result;
                };
                leitor.readAsDataURL(arquivo);
            });
        }

        larguraInput.addEventListener('input', function () {
            let valor = Number(this.value) || 10;
            valor = Math.max(10, Math.min(valor, Number(larguraRange.max || 5000)));
            this.value = valor;
            larguraRange.value = valor;
            atualizarPreview();
        });

        alturaInput.addEventListener('input', function () {
            let valor = Number(this.value) || 10;
            valor = Math.max(10, Math.min(valor, Number(alturaRange.max || 5000)));
            this.value = valor;
            alturaRange.value = valor;
            atualizarPreview();
        });

        larguraRange.addEventListener('input', function () {
            larguraInput.value = this.value;
            atualizarPreview();
        });

        alturaRange.addEventListener('input', function () {
            alturaInput.value = this.value;
            atualizarPreview();
        });

        atualizarLimitesOriginais();
        atualizarPreview();
    });
</script>
@stop