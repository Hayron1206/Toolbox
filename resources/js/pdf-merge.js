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

    if (!fileInput || !listaFicheiros || !form) return;

    function atualizarSelecaoTodos() {
        const checkboxes = listaFicheiros.querySelectorAll('.pdf-select-checkbox');
        const marcados = Array.from(checkboxes).filter(checkbox => checkbox.checked).length;
        selecionarTodos.checked = checkboxes.length > 0 && marcados === checkboxes.length;
    }

    async function carregarPdfJs() {
        if (window.pdfjsLib) return;

        const script = document.createElement('script');
        script.src = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js';
        script.async = true;
        document.head.appendChild(script);

        await new Promise((resolve, reject) => {
            script.onload = resolve;
            script.onerror = reject;
        });
        window.pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';
    }

    async function gerarThumbnailPdf(file, container) {
        try {
            await carregarPdfJs();
            const arrayBuffer = await file.arrayBuffer();
            const pdf = await window.pdfjsLib.getDocument({ data: arrayBuffer }).promise;
            const page = await pdf.getPage(1);
            const viewport = page.getViewport({ scale: 0.5 });
            const canvas = document.createElement('canvas');
            canvas.width = viewport.width;
            canvas.height = viewport.height;
            await page.render({ canvasContext: canvas.getContext('2d'), viewport }).promise;

            const thumb = document.createElement('img');
            thumb.src = canvas.toDataURL('image/png');
            container.replaceChildren(thumb);
        } catch (error) {
            container.innerHTML = '<i class="fas fa-file-pdf text-danger" style="font-size: 2.2rem;"></i>';
        }
    }

    function criarBotaoExcluir(index) {
        const button = document.createElement('button');
        button.type = 'button';
        button.className = 'pdf-delete-btn';
        button.title = 'Excluir arquivo';
        button.setAttribute('aria-label', 'Excluir arquivo');
        button.innerHTML = '<i class="fa fa-trash"></i>';
        button.addEventListener('click', () => {
            ToolboxFileQueue.removeFileAt(fileInput, index);
            renderListaFicheiros(Array.from(fileInput.files));
        });
        return button;
    }

    function renderListaFicheiros(files) {
        listaFicheiros.replaceChildren();
        const arquivos = Array.from(files);

        if (!arquivos.length) {
            listaFicheiros.classList.add('d-none');
            acoesMultiSelecao.classList.add('d-none');
            selecionarTodos.checked = false;
            return;
        }

        listaFicheiros.classList.remove('d-none');
        acoesMultiSelecao.classList.remove('d-none');

        arquivos.forEach((file, index) => {
            const item = document.createElement('li');
            item.className = 'pdf-file-item';
            item.draggable = true;
            item.dataset.index = index;

            const itemTop = document.createElement('div');
            itemTop.className = 'pdf-item-top';
            const checkboxWrap = document.createElement('label');
            checkboxWrap.className = 'pdf-item-check';
            checkboxWrap.innerHTML = `<input type="checkbox" class="pdf-select-checkbox" data-index="${index}">`;
            itemTop.append(checkboxWrap, criarBotaoExcluir(index));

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
            const tamanho = file.size < 1024 * 1024
                ? `${(file.size / 1024).toLocaleString('pt-BR', { minimumFractionDigits: 1, maximumFractionDigits: 1 })} KB`
                : `${(file.size / (1024 * 1024)).toLocaleString('pt-BR', { minimumFractionDigits: 2, maximumFractionDigits: 2 })} MB`;
            sizeSpan.textContent = `Tamanho: ${tamanho}`;
            meta.append(nameWrap, sizeSpan);
            item.append(itemTop, thumb, meta);
            listaFicheiros.appendChild(item);

            gerarThumbnailPdf(file, thumb);
            checkboxWrap.querySelector('input').addEventListener('change', atualizarSelecaoTodos);
            item.addEventListener('dragstart', () => {
                draggedIndex = index;
                item.classList.add('dragging');
            });
            item.addEventListener('dragend', () => {
                draggedIndex = null;
                item.classList.remove('dragging');
            });
            item.addEventListener('dragover', event => event.preventDefault());
            item.addEventListener('drop', event => {
                event.preventDefault();
                const targetIndex = Number(item.dataset.index);
                if (draggedIndex === null || draggedIndex === targetIndex) return;
                const arquivosReordenados = ToolboxFileQueue.moveFile(fileInput, draggedIndex, targetIndex);
                renderListaFicheiros(arquivosReordenados);
            });
        });

        atualizarSelecaoTodos();
    }

    fileInput.addEventListener('change', () => renderListaFicheiros(fileInput.files));
    selecionarTodos.addEventListener('change', () => {
        listaFicheiros.querySelectorAll('.pdf-select-checkbox').forEach(checkbox => {
            checkbox.checked = selecionarTodos.checked;
        });
    });
    btnExcluirSelecionados.addEventListener('click', () => {
        const indices = Array.from(listaFicheiros.querySelectorAll('.pdf-select-checkbox'))
            .filter(checkbox => checkbox.checked)
            .map(checkbox => Number(checkbox.dataset.index));
        if (!indices.length) return;

        const restantes = Array.from(fileInput.files).filter((_, index) => !indices.includes(index));
        ToolboxFileQueue.setInputFiles(fileInput, restantes);
        renderListaFicheiros(restantes);
    });

    form.addEventListener('submit', function () {
        if (!fileInput.files.length) return;
        barraProgresso.classList.remove('d-none');
        btnSubmit.disabled = true;
        btnSubmit.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> PROCESSANDO...';

        setTimeout(() => {
            btnSubmit.disabled = false;
            btnSubmit.innerHTML = '<i class="fas fa-magic mr-2"></i> UNIR PDFs E SALVAR';
            barraProgresso.classList.add('d-none');
        }, 4000);
    });
});

