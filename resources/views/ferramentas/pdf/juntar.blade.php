@extends('adminlte::page')

@section('title', 'Juntar PDFs')

@section('content_header')
    <div class="d-flex align-items-center mt-3 ml-3">
        <h1 class="mb-0"><i class="fas fa-file-pdf mr-2 text-danger"></i> Juntar PDFs</h1>
    </div>
    <p class="text-muted mt-2 ml-3">Una vários ficheiros PDF em um único documento na ordem selecionada.</p>
@stop

@section('content')
<div class="row">
    <div class="col-12">

        @if ($errors->any())
            <x-adminlte-alert theme="danger" title="Atenção!" dismissable>
                @foreach ($errors->all() as $error)
                    <p class="mb-0">{{ $error }}</p>
                @endforeach
            </x-adminlte-alert>
        @endif

        <div class="card card-danger card-outline shadow-sm border-0">
            <div class="card-body p-4">
                <h5 class="text-danger mb-3"><i class="fas fa-layer-group mr-2"></i> Unir Vários Arquivos PDF</h5>

                <p class="text-muted mb-4">Selecione os PDFs, veja a pré-visualização das páginas e arraste os itens para definir a ordem final do documento.</p>

                <form id="formJuntarPdf" action="{{ route('ferramentas.pdf.juntar.post') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <x-adminlte-input-file id="pdfFiles" name="pdfs[]" label="Selecione os PDFs" placeholder="Escolher ficheiros..."
                        legend="Procurar" multiple accept=".pdf">
                        <x-slot name="prependSlot">
                            <div class="input-group-text bg-danger">
                                <i class="fas fa-upload"></i>
                            </div>
                        </x-slot>
                    </x-adminlte-input-file>

                    <div class="alert alert-light border mb-3">
                        <i class="fas fa-arrows-alt mr-2 text-danger"></i>
                        Arraste os arquivos para reorganizar a ordem antes de unir.
                    </div>

                    <div id="acoesMultiSelecao" class="d-none mb-3">
                        <label class="custom-control custom-checkbox mr-3 d-inline-block">
                            <input type="checkbox" id="selecionarTodos" class="custom-control-input">
                            <span class="custom-control-label">Selecionar todos</span>
                        </label>
                        <button type="button" id="btnExcluirSelecionados" class="btn btn-outline-danger btn-sm">
                            <i class="fa fa-trash mr-1"></i> Excluir selecionados
                        </button>
                    </div>

                    <ul id="listaFicheiros" class="list-group mb-4 d-none pdf-order-list"></ul>

                    <div id="barraProgresso" class="d-none mb-4">
                        <p class="text-center mb-1 text-muted text-sm font-weight-bold">
                            <i class="fas fa-spinner fa-spin mr-1"></i> A processar e a unir os PDFs...
                        </p>
                        <div class="progress progress-sm">
                            <div class="progress-bar progress-bar-striped progress-bar-animated bg-danger" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100" style="width: 100%"></div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-center mt-2">
                        <button type="submit" id="btnSubmit" class="btn btn-danger btn-lg px-5">
                            <i class="fas fa-magic mr-2"></i> UNIR PDFs E SALVAR
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>
@stop

@section('plugins.BsCustomFileInput', true)

@section('css')
<style>
    .pdf-order-list {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 12px;
        padding: 0;
        list-style: none;
    }

    .pdf-file-item {
        display: flex;
        flex-direction: column;
        gap: 10px;
        padding: 12px;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        background: #fff;
        box-shadow: 0 2px 6px rgba(0,0,0,0.04);
        cursor: grab;
        transition: all 0.2s ease;
        position: relative;
    }

    .pdf-file-item:hover {
        border-color: #dc3545;
        box-shadow: 0 6px 12px rgba(220, 53, 69, 0.12);
    }

    .pdf-file-item.dragging {
        opacity: 0.5;
        transform: scale(0.98);
    }

    .pdf-item-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin-bottom: 4px;
    }

    .pdf-item-check {
        display: flex;
        align-items: center;
        gap: 6px;
        min-width: 18px;
    }

    .pdf-thumb {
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

    .pdf-thumb canvas,
    .pdf-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .pdf-file-meta {
        display: flex;
        flex-direction: column;
        gap: 8px;
        width: 100%;
    }

    .pdf-name-wrap {
        width: 100%;
        max-width: 100%;
        overflow: hidden;
        position: relative;
        background: transparent;
        border-radius: 6px;
        padding: 2px 4px;
        min-height: 18px;
        height: 22px;
    }

    .pdf-file-name {
        display: inline-block;
        white-space: nowrap;
        min-width: 100%;
        font-size: 0.8rem;
        line-height: 1.4;
        animation: pdf-marquee 20s linear infinite;
    }

    @keyframes pdf-marquee {
        0% {
            transform: translateX(0%);
        }
        100% {
            transform: translateX(-20%);
        }
    }

    .pdf-file-label {
        font-size: 0.7rem;
        color: #6c757d;
        font-weight: 600;
        letter-spacing: 0.04em;
        text-transform: uppercase;
    }

    .pdf-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 6px;
        width: 100%;
    }

    .pdf-delete-btn {
        border: none;
        background: transparent;
        color: #dc3545;
        font-size: 1rem;
        line-height: 1;
        padding: 4px 6px;
        border-radius: 6px;
    }

    .pdf-delete-btn:hover {
        background: rgba(220, 53, 69, 0.08);
    }

    .pdf-order-list .list-group-item {
        grid-column: 1 / -1;
    }
</style>
@stop

@section('js')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const fileInput = document.getElementById('pdfFiles');
        const listaFicheiros = document.getElementById('listaFicheiros');
        const form = document.getElementById('formJuntarPdf');
        const barraProgresso = document.getElementById('barraProgresso');
        const btnSubmit = document.getElementById('btnSubmit');
        const acoesMultiSelecao = document.getElementById('acoesMultiSelecao');
        const selecionarTodos = document.getElementById('selecionarTodos');
        const btnExcluirSelecionados = document.getElementById('btnExcluirSelecionados');

        let draggedIndex = null;

        function refreshInputFilesFromList(files) {
            const dataTransfer = new DataTransfer();
            files.forEach(file => dataTransfer.items.add(file));
            fileInput.files = dataTransfer.files;
        }

        function atualizarSelecaoTodos() {
            if (!fileInput || !fileInput.files || !fileInput.files.length) {
                selecionarTodos.checked = false;
                return;
            }

            const checkboxes = listaFicheiros.querySelectorAll('.pdf-select-checkbox');
            const total = checkboxes.length;
            const marcados = Array.from(checkboxes).filter(cb => cb.checked).length;
            selecionarTodos.checked = total > 0 && marcados === total;
        }

        async function gerarThumbnailPdf(file, container) {
            if (!window.pdfjsLib) {
                const script = document.createElement('script');
                script.src = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js';
                script.async = true;
                document.head.appendChild(script);

                await new Promise((resolve, reject) => {
                    script.onload = () => {
                        window.pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';
                        resolve();
                    };
                    script.onerror = reject;
                });
            }

            try {
                const arrayBuffer = await file.arrayBuffer();
                const pdf = await window.pdfjsLib.getDocument({ data: arrayBuffer }).promise;
                const page = await pdf.getPage(1);
                const viewport = page.getViewport({ scale: 0.5 });
                const canvas = document.createElement('canvas');
                const context = canvas.getContext('2d');

                canvas.width = viewport.width;
                canvas.height = viewport.height;
                await page.render({ canvasContext: context, viewport }).promise;

                const thumb = document.createElement('img');
                thumb.src = canvas.toDataURL('image/png');
                container.innerHTML = '';
                container.appendChild(thumb);
            } catch (error) {
                container.innerHTML = '<i class="fas fa-file-pdf text-danger" style="font-size: 2.2rem;"></i>';
            }
        }

        function renderListaFicheiros(files) {
            listaFicheiros.innerHTML = '';

            if (!files.length) {
                listaFicheiros.classList.add('d-none');
                acoesMultiSelecao.classList.add('d-none');
                selecionarTodos.checked = false;
                return;
            }

            listaFicheiros.classList.remove('d-none');
            acoesMultiSelecao.classList.remove('d-none');

            Array.from(files).forEach((file, index) => {
                const item = document.createElement('li');
                item.className = 'pdf-file-item';
                item.draggable = true;
                item.dataset.index = index;

                const itemTop = document.createElement('div');
                itemTop.className = 'pdf-item-top';

                const checkboxWrap = document.createElement('label');
                checkboxWrap.className = 'pdf-item-check';
                checkboxWrap.innerHTML = '<input type="checkbox" class="pdf-select-checkbox" data-index="' + index + '">';

                const deleteBtn = document.createElement('button');
                deleteBtn.type = 'button';
                deleteBtn.className = 'pdf-delete-btn';
                deleteBtn.title = 'Excluir arquivo';
                deleteBtn.innerHTML = '<i class="fa fa-trash"></i>';
                deleteBtn.addEventListener('click', function () {
                    const filesArray = Array.from(fileInput.files);
                    filesArray.splice(index, 1);
                    refreshInputFilesFromList(filesArray);

                    const itemAtual = listaFicheiros.querySelectorAll('.pdf-file-item')[index];
                    if (itemAtual) itemAtual.remove();

                    if (filesArray.length === 0) {
                        renderListaFicheiros([]);
                    }
                });

                itemTop.appendChild(checkboxWrap);
                itemTop.appendChild(deleteBtn);

                const thumb = document.createElement('div');
                thumb.className = 'pdf-thumb';
                thumb.innerHTML = '<span class="text-muted"><i class="fas fa-spinner fa-spin mr-1"></i> PDF</span>';

                const meta = document.createElement('div');
                meta.className = 'pdf-file-meta';

                const nameWrap = document.createElement('div');
                nameWrap.className = 'pdf-name-wrap';

                const nameSpan = document.createElement('span');
                nameSpan.className = 'pdf-file-name';
                nameSpan.textContent = file.name;
                nameWrap.appendChild(nameSpan);

                const sizeSpan = document.createElement('span');
                sizeSpan.className = 'pdf-file-label';
                sizeSpan.textContent = (file.size / 1024 / 1024).toFixed(2) + ' MB';

                const actions = document.createElement('div');
                actions.className = 'pdf-actions';
                actions.appendChild(deleteBtn.cloneNode(true));

                meta.appendChild(nameWrap);
                meta.appendChild(sizeSpan);
                meta.appendChild(actions);

                item.appendChild(itemTop);
                item.appendChild(thumb);
                item.appendChild(meta);
                listaFicheiros.appendChild(item);

                gerarThumbnailPdf(file, thumb);

                checkboxWrap.querySelector('input').addEventListener('change', function () {
                    atualizarSelecaoTodos();
                });

                item.addEventListener('dragstart', () => {
                    draggedIndex = index;
                    item.classList.add('dragging');
                });

                item.addEventListener('dragend', () => {
                    draggedIndex = null;
                    item.classList.remove('dragging');
                });

                item.addEventListener('dragover', (event) => {
                    event.preventDefault();
                });

                item.addEventListener('drop', (event) => {
                    event.preventDefault();
                    const targetIndex = Number(item.dataset.index);
                    if (draggedIndex === null || draggedIndex === targetIndex) return;

                    const filesArray = Array.from(fileInput.files);
                    const [movedItem] = filesArray.splice(draggedIndex, 1);
                    filesArray.splice(targetIndex, 0, movedItem);

                    refreshInputFilesFromList(filesArray);
                    renderListaFicheiros(filesArray);
                });
            });

            atualizarSelecaoTodos();
        }

        if (fileInput) {
            fileInput.addEventListener('change', function () {
                renderListaFicheiros(this.files);
            });
        }

        if (selecionarTodos) {
            selecionarTodos.addEventListener('change', function () {
                const checkboxes = listaFicheiros.querySelectorAll('.pdf-select-checkbox');
                checkboxes.forEach(cb => cb.checked = selecionarTodos.checked);
            });
        }

        if (btnExcluirSelecionados) {
            btnExcluirSelecionados.addEventListener('click', function () {
                const checkboxes = listaFicheiros.querySelectorAll('.pdf-select-checkbox');
                const indices = Array.from(checkboxes)
                    .filter(cb => cb.checked)
                    .map(cb => Number(cb.dataset.index));

                if (!indices.length) return;

                const filesArray = Array.from(fileInput.files);
                const remaining = filesArray.filter((_, idx) => !indices.includes(idx));

                refreshInputFilesFromList(remaining);

                const items = Array.from(listaFicheiros.querySelectorAll('.pdf-file-item'));
                indices.slice().reverse().forEach(index => {
                    if (items[index]) items[index].remove();
                });

                if (remaining.length === 0) {
                    renderListaFicheiros([]);
                }
            });
        }

        if (form) {
            form.addEventListener('submit', function () {
                if (fileInput.files.length > 0) {
                    barraProgresso.classList.remove('d-none');
                    btnSubmit.disabled = true;
                    btnSubmit.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> PROCESSANDO...';

                    setTimeout(() => {
                        btnSubmit.disabled = false;
                        btnSubmit.innerHTML = '<i class="fas fa-magic mr-2"></i> UNIR PDFs E SALVAR';
                        barraProgresso.classList.add('d-none');
                    }, 4000);
                }
            });
        }
    });
</script>
@stop