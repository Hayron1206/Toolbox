@extends('adminlte::page')

@section('title', 'Imagens para PDF')

@section('content_header')
    <div class="d-flex align-items-center mt-3 ml-3">
        <h1 class="mb-0"><i class="fas fa-file-image text-danger mr-2"></i> Converter Imagens em PDF</h1>
    </div>
    <p class="text-muted mt-2 ml-3">Selecione múltiplas imagens para unir num único documento PDF.</p>
@stop

@section('content')
{{-- Estilo CSS necessário para a ilusão do input escondido --}}
<style>
    /* Container principal do input */
    .custom-file-upload {
        position: relative;
        cursor: pointer;
    }

    /* O Input Real (Invisível mas clicável por cima) */
    .custom-file-upload input[type="file"] {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        opacity: 0; /* Esconde o "Escolher ficheiros" padrão */
        cursor: pointer;
        z-index: 10; /* Garante que fica por cima */
    }

    /* O Input Falso (O que o utilizador vê) */
    .custom-file-upload .form-control-falso {
        background-color: #fff;
        cursor: pointer;
        color: #6c757d; /* Cor de placeholder */
    }

    /* Garante que o span do lixo fica acessível mesmo com o input invisível por cima */
    .input-group-append {
        position: relative;
        z-index: 20; 
    }

    .image-order-list {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 12px;
        padding: 0;
        list-style: none;
    }

    .image-file-item {
        display: flex;
        flex-direction: column;
        gap: 10px;
        padding: 12px;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        background: #fff;
        box-shadow: 0 2px 6px rgba(0,0,0,0.04);
        transition: all 0.2s ease;
        position: relative;
    }

    .image-file-item:hover {
        border-color: #28a745;
        box-shadow: 0 6px 12px rgba(40, 167, 69, 0.12);
    }

    .image-thumb {
        width: 100%;
        height: 180px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        background: linear-gradient(135deg, #f8f9fa 0%, #eef2f7 100%);
        border: 1px solid #e9ecef;
        overflow: hidden;
    }

    .image-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .image-file-meta {
        display: flex;
        flex-direction: column;
        gap: 8px;
        width: 100%;
    }

    .image-file-name-wrap {
        width: 100%;
        max-width: 100%;
        overflow: hidden;
        position: relative;
        border-radius: 6px;
        background: transparent;
        padding: 2px 4px;
        min-height: 18px;
        height: 22px;
    }

    .image-file-name {
        display: inline-block;
        white-space: nowrap;
        min-width: 100%;
        font-size: 0.8rem;
        line-height: 1.4;
        animation: image-marquee 20s linear infinite;
    }

    @keyframes image-marquee {
        0% {
            transform: translateX(0%);
        }
        100% {
            transform: translateX(-20%);
        }
    }

    .image-file-size {
        font-size: 0.72rem;
        color: #6c757d;
        font-weight: 600;
        white-space: nowrap;
    }

    .image-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 6px;
        width: 100%;
    }

    .image-delete-btn {
        border: none;
        background: transparent;
        color: #dc3545;
        font-size: 1rem;
        line-height: 1;
        padding: 4px 6px;
        border-radius: 6px;
    }

    .image-delete-btn:hover {
        background: rgba(220, 53, 69, 0.08);
    }

    .image-order-list .list-group-item {
        grid-column: 1 / -1;
    }
</style>

<div class="row">
    <div class="col-12">
        <div class="card card-primary card-outline shadow-sm">
            <div class="card-header">
                <h3 class="card-title">Configure e gere o seu PDF</h3>
            </div>
            <div class="card-body">
        <form action="{{ route('ferramentas.pdf.imagens_para_pdf.post') }}" method="POST" enctype="multipart/form-data" id="form-img-pdf">
            @csrf
            
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="row">
                <div class="col-12">
                    {{-- 1. CAMPO: Título do Ficheiro --}}
                    <div class="form-group mb-3">
                        <label for="nome_arquivo">Nome do Ficheiro Final (Opcional)</label>
                        <div class="input-group">
                            <input type="text" class="form-control" id="nome_arquivo" name="nome_arquivo" placeholder="Ex: fotos_ferias">
                            <div class="input-group-append">
                                <span class="input-group-text text-muted">.pdf</span>
                            </div>
                        </div>
                        <small class="text-muted">Se deixar em branco: <b>img_para_pdf.pdf</b></small>
                    </div>

                    <div class="form-group mb-3">
                        <label for="margem"><i class="fa fa-arrows-v mr-2"></i>Margem da página</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fa fa-crop"></i></span>
                            </div>
                            <select class="form-control" id="margem" name="margem">
                                <option value="pequena">Pequena</option>
                                <option value="grande">Grande</option>
                                <option value="nenhuma">Sem margem</option>
                            </select>
                        </div>
                    </div>

                    {{-- 2. CAMPO: Input de Imagens ILUSIONISTA --}}
                    <div class="form-group mb-4">
                        <label for="imagens">Escolha as Imagens (Selecione várias)</label>

                        <div class="input-group custom-file-upload">
                            <input type="file" id="imagens" name="imagens[]" accept="image/*" multiple required>
                            <input type="text" class="form-control form-control-falso" id="input-falso-texto" readonly placeholder="Clique para selecionar imagens do PC...">

                            <div class="input-group-append" style="cursor: pointer;" onclick="limparArquivos()" title="Limpar Tudo">
                                <span class="input-group-text bg-white text-danger">
                                    <i class="fa fa-trash"></i>
                                </span>
                            </div>
                        </div>
                    </div>

                    {{-- 3. BARRA DE PROGRESSO --}}
                    <div id="area-progresso" class="form-group d-none mt-3">
                        <label class="text-success"><i class="fa fa-spinner fa-spin mr-1"></i> A gerar PDF...</label>
                        <div class="progress" style="height: 20px;">
                            <div id="barra-progresso" class="progress-bar progress-bar-striped progress-bar-animated bg-success" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" style="width: 0%">
                                <span id="texto-progresso" class="font-weight-bold" style="font-size: 12px;">0%</span>
                            </div>
                        </div>
                    </div>

                    {{-- 4. BOTÃO CONVERTER --}}
                    <div class="form-group mt-3">
                        <button type="submit" id="btn-submit" class="btn btn-success shadow-sm">
                            <i class="fa fa-file-pdf mr-2"></i> Converter para PDF
                        </button>
                    </div>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-12">
                    <div class="form-group mb-0">
                        <label>Imagens Selecionadas na Fila:</label>
                        <ul id="lista-arquivos" class="list-group shadow-sm image-order-list" style="min-height: 250px; max-height: 420px; overflow-y: auto;">
                            <li class="list-group-item text-muted text-center bg-light mt-4" style="border: none;">Nenhuma imagem selecionada ainda.</li>
                        </ul>
                    </div>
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
    const inputImagem = document.getElementById('imagens');
    const inputFalso = document.getElementById('input-falso-texto');
    const listaArquivos = document.getElementById('lista-arquivos');
    const formImgPdf = document.getElementById('form-img-pdf');
    const rotacoesPorIndice = new Map();

    if (inputImagem) {
        inputImagem.addEventListener('change', mostrarArquivos);
    }

    function refreshInputFilesFromList(files) {
        const dataTransfer = new DataTransfer();
        files.forEach(file => dataTransfer.items.add(file));
        inputImagem.files = dataTransfer.files;
    }

    async function criarArquivoRotacionado(file, graus) {
        if (graus % 360 === 0) {
            return file;
        }

        const url = URL.createObjectURL(file);
        const image = await new Promise((resolve, reject) => {
            const img = new Image();
            img.onload = () => resolve(img);
            img.onerror = reject;
            img.src = url;
        });

        const canvas = document.createElement('canvas');
        const context = canvas.getContext('2d');

        const isVertical = Math.abs(graus) % 180 !== 0;
        canvas.width = isVertical ? image.height : image.width;
        canvas.height = isVertical ? image.width : image.height;

        context.translate(canvas.width / 2, canvas.height / 2);
        context.rotate((graus * Math.PI) / 180);
        context.drawImage(image, -image.width / 2, -image.height / 2);

        const formato = file.type || 'image/png';
        const blob = await new Promise((resolve) => {
            canvas.toBlob(resolve, formato, 0.95);
        });

        return new File([blob], file.name, {
            type: formato,
            lastModified: Date.now()
        });
    }

    async function rotacionarImagem(index, sentido = 1) {
        const arquivos = Array.from(inputImagem.files);
        const grauAtual = rotacoesPorIndice.get(index) || 0;
        const novoGrau = (grauAtual + (sentido * 90) + 360) % 360;
        rotacoesPorIndice.set(index, novoGrau);

        const arquivoAtual = arquivos[index];
        if (!arquivoAtual) return;

        const arquivoRotado = await criarArquivoRotacionado(arquivoAtual, novoGrau);
        arquivos[index] = arquivoRotado;
        refreshInputFilesFromList(arquivos);

        const itemAtual = listaArquivos.querySelectorAll('.image-file-item')[index];
        if (!itemAtual) return;

        const imgAtual = itemAtual.querySelector('img');
        if (imgAtual) {
            imgAtual.style.transform = `rotate(${novoGrau}deg)`;
            imgAtual.src = URL.createObjectURL(arquivoRotado);
        }
    }

    function mostrarArquivos() {
        listaArquivos.innerHTML = '';

        if (!inputImagem.files || inputImagem.files.length === 0) {
            listaArquivos.innerHTML = '<li class="list-group-item text-muted text-center bg-light mt-4" style="border: none;">Nenhuma imagem selecionada ainda.</li>';
            inputFalso.value = '';
            return;
        }

        inputFalso.value = inputImagem.files.length + ' ficheiro(s) selecionado(s)';
        inputFalso.style.color = '#495057';

        Array.from(inputImagem.files).forEach((file, index) => {
            const grauAtual = rotacoesPorIndice.get(index) || 0;
            const li = document.createElement('li');
            li.className = 'image-file-item';

            const thumb = document.createElement('div');
            thumb.className = 'image-thumb';

            const img = document.createElement('img');
            img.src = URL.createObjectURL(file);
            img.alt = file.name;
            img.style.transform = `rotate(${grauAtual}deg)`;
            img.style.objectFit = 'contain';
            img.style.background = '#f8f9fa';
            thumb.appendChild(img);

            const meta = document.createElement('div');
            meta.className = 'image-file-meta';

            const nomeWrap = document.createElement('div');
            nomeWrap.className = 'image-file-name-wrap';

            const nome = document.createElement('span');
            nome.className = 'image-file-name';
            nome.textContent = file.name;
            nomeWrap.appendChild(nome);

            const tamanho = document.createElement('span');
            tamanho.className = 'image-file-size';
            tamanho.textContent = (file.size / (1024 * 1024)).toFixed(2) + ' MB';

            const acciones = document.createElement('div');
            acciones.className = 'image-actions';

            const btRotacionar = document.createElement('button');
            btRotacionar.type = 'button';
            btRotacionar.className = 'btn btn-sm btn-outline-secondary';
            btRotacionar.title = 'Girar imagem';
            btRotacionar.setAttribute('aria-label', 'Girar imagem');
            btRotacionar.innerHTML = '<i class="fas fa-redo-alt"></i>';
            btRotacionar.addEventListener('click', function () {
                rotacionarImagem(index, 1);
            });

            const deleteBtn = document.createElement('button');
            deleteBtn.type = 'button';
            deleteBtn.className = 'image-delete-btn';
            deleteBtn.title = 'Remover imagem';
            deleteBtn.setAttribute('aria-label', 'Remover imagem');
            deleteBtn.innerHTML = '<i class="fa fa-trash"></i>';
            deleteBtn.addEventListener('click', function () {
                const filesArray = Array.from(inputImagem.files);
                filesArray.splice(index, 1);
                rotacoesPorIndice.delete(index);
                for (let i = index; i < filesArray.length; i++) {
                    if (rotacoesPorIndice.has(i + 1)) {
                        rotacoesPorIndice.set(i, rotacoesPorIndice.get(i + 1));
                        rotacoesPorIndice.delete(i + 1);
                    }
                }
                refreshInputFilesFromList(filesArray);
                mostrarArquivos();
            });

            meta.appendChild(nomeWrap);
            meta.appendChild(tamanho);

            acciones.appendChild(btRotacionar);
            acciones.appendChild(deleteBtn);
            meta.appendChild(acciones);

            li.appendChild(thumb);
            li.appendChild(meta);
            listaArquivos.appendChild(li);
        });
    }

    function limparArquivos() {
        formImgPdf.reset();
        rotacoesPorIndice.clear();
        mostrarArquivos();
        inputFalso.style.color = '#6c757d';
    }

    if (formImgPdf) {
        formImgPdf.addEventListener('submit', function(e) {
            if (inputImagem.files.length === 0) return;

            e.preventDefault();

            const btnSubmit = document.getElementById('btn-submit');
            const areaProgresso = document.getElementById('area-progresso');
            const barra = document.getElementById('barra-progresso');
            const texto = document.getElementById('texto-progresso');

            btnSubmit.disabled = true;
            btnSubmit.classList.add('disabled');
            areaProgresso.classList.remove('d-none');

            let width = 0;
            const passos = [8, 16, 28, 42, 57, 71, 86, 100];
            let indice = 0;

            const intervalo = setInterval(function () {
                if (indice >= passos.length) {
                    clearInterval(intervalo);
                    barra.style.width = '100%';
                    barra.setAttribute('aria-valuenow', '100');
                    texto.innerText = '100%';

                    setTimeout(function () {
                        formImgPdf.submit();
                    }, 500);
                    return;
                }

                width = passos[indice];
                barra.style.width = width + '%';
                barra.setAttribute('aria-valuenow', width);
                texto.innerText = width + '%';
                indice++;
            }, 350);
        });
    }
</script>
@stop