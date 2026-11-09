document.addEventListener('DOMContentLoaded', function () {
    function formatarTamanhoArquivo(bytes) {
        if (bytes < 1024) return `${bytes} B`;
        if (bytes < 1024 * 1024) {
            return `${(bytes / 1024).toLocaleString('pt-BR', { minimumFractionDigits: 1, maximumFractionDigits: 1 })} KB`;
        }

        return `${(bytes / (1024 * 1024)).toLocaleString('pt-BR', { minimumFractionDigits: 2, maximumFractionDigits: 2 })} MB`;
    }

    document.querySelectorAll('[data-image-queue="simple"]').forEach(queue => {
        const inputImagem = document.getElementById(queue.dataset.inputId);
        if (!inputImagem) return;

        const labelUpload = inputImagem.parentElement?.querySelector('.custom-file-label');

        function mostrarPreviews() {
            (queue.previewUrls || []).forEach(url => URL.revokeObjectURL(url));
            queue.previewUrls = [];
            queue.replaceChildren();

            const arquivos = Array.from(inputImagem.files || []);
            queue.classList.toggle('d-none', arquivos.length === 0);
            if (labelUpload) {
                labelUpload.textContent = arquivos.length
                    ? `${arquivos.length} arquivo(s) selecionado(s)`
                    : 'Selecione uma ou mais imagens...';
            }

            arquivos.forEach((arquivo, indice) => {
                const item = document.createElement('li');
                item.className = 'image-file-item';

                const thumb = document.createElement('div');
                thumb.className = 'image-thumb';
                const preview = document.createElement('img');
                const previewUrl = URL.createObjectURL(arquivo);
                queue.previewUrls.push(previewUrl);
                preview.src = previewUrl;
                preview.alt = `Prévia de ${arquivo.name}`;
                preview.style.objectFit = 'contain';
                preview.style.background = '#f8f9fa';
                thumb.appendChild(preview);

                const meta = document.createElement('div');
                meta.className = 'image-file-meta';
                const nome = document.createElement('div');
                nome.className = 'image-file-name-wrap';
                const textoNome = document.createElement('span');
                textoNome.className = 'image-file-name';
                textoNome.textContent = arquivo.name;
                nome.appendChild(textoNome);

                const extensao = arquivo.name.includes('.')
                    ? arquivo.name.split('.').pop().toUpperCase()
                    : 'SEM EXTENSÃO';
                const detalhes = document.createElement('span');
                detalhes.className = 'image-file-size';
                detalhes.textContent = `${extensao} · Tamanho: ${formatarTamanhoArquivo(arquivo.size)}`;

                const acoes = document.createElement('div');
                acoes.className = 'image-actions';
                const remover = document.createElement('button');
                remover.type = 'button';
                remover.className = 'image-delete-btn';
                remover.title = 'Remover imagem';
                remover.setAttribute('aria-label', `Remover ${arquivo.name}`);
                remover.innerHTML = '<i class="fa fa-trash" aria-hidden="true"></i>';
                remover.addEventListener('click', function () {
                    window.ToolboxFileQueue?.removeFileAt(inputImagem, indice);
                    mostrarPreviews();
                });
                acoes.appendChild(remover);

                meta.append(nome, detalhes, acoes);
                item.append(thumb, meta);
                queue.appendChild(item);
            });
        }

        inputImagem.addEventListener('change', mostrarPreviews);
        mostrarPreviews();
    });

    const inputImagem = document.getElementById('imagens');
    const inputFalso = document.getElementById('input-falso-texto');
    const listaArquivos = document.getElementById('lista-arquivos');
    const formImgPdf = document.getElementById('form-img-pdf');
    const ordemImagens = document.getElementById('ordem_imagens');
    const tamPagina = document.getElementById('tamanho_pagina');
    const customPageSize = document.getElementById('custom-page-size');
    const resumoArquivos = document.getElementById('resumo-arquivos');
    const ordenarArquivos = document.getElementById('ordenar-arquivos');
    const inverterArquivos = document.getElementById('inverter-arquivos');
    const areaUpload = document.querySelector('.custom-file-upload');
    const mensagemArquivos = document.getElementById('mensagem-arquivos');
    const rotacoesPorArquivo = new Map();
    let indiceArrastado = null;

    if (!inputImagem || !formImgPdf) return;

    inputImagem.addEventListener('change', function () {
        adicionarArquivos(Array.from(inputImagem.files || []));
    });

    if (areaUpload) {
        ['dragenter', 'dragover'].forEach(eventName => {
            areaUpload.addEventListener(eventName, function (event) {
                event.preventDefault();
                areaUpload.classList.add('is-dragging');
            });
        });

        ['dragleave', 'drop'].forEach(eventName => {
            areaUpload.addEventListener(eventName, function (event) {
                event.preventDefault();
                areaUpload.classList.remove('is-dragging');
            });
        });

        areaUpload.addEventListener('drop', function (event) {
            adicionarArquivos(Array.from(event.dataTransfer.files || []));
        });
    }

    if (tamPagina) {
        tamPagina.addEventListener('change', function () {
            customPageSize.style.display = this.value === 'personalizada' ? 'flex' : 'none';
        });
    }

    function atualizarOrdemHidden() {
        ordemImagens.value = Array.from(inputImagem.files || []).map((_, index) => index).join(',');
    }

    function refreshInputFilesFromList(files) {
        ToolboxFileQueue.setInputFiles(inputImagem, files);
        atualizarOrdemHidden();
    }

    function atualizarResumo() {
        const arquivos = Array.from(inputImagem.files || []);
        const tamanhoTotal = arquivos.reduce((total, file) => total + file.size, 0);
        resumoArquivos.textContent = arquivos.length
            ? `${arquivos.length} imagem(ns) · Tamanho total: ${formatarTamanhoArquivo(tamanhoTotal)}`
            : 'Nenhuma imagem';
    }

    function mostrarMensagemArquivos(mensagem = '', tipo = 'muted') {
        mensagemArquivos.className = `small mt-2 text-${tipo}`;
        mensagemArquivos.textContent = mensagem;
    }

    function adicionarArquivos(novosArquivos) {
        const tiposPermitidos = ['image/jpeg', 'image/png', 'image/webp'];
        const validos = novosArquivos.filter(file => {
            if (!tiposPermitidos.includes(file.type)) {
                mostrarMensagemArquivos(`O arquivo "${file.name}" não é JPG, PNG ou WEBP.`, 'danger');
                return false;
            }

            if (file.size > 5 * 1024 * 1024) {
                mostrarMensagemArquivos(`O arquivo "${file.name}" ultrapassa o limite de 5 MB.`, 'danger');
                return false;
            }

            return true;
        });

        if (validos.length === 0) return;

        const resultado = ToolboxFileQueue.appendUniqueFiles(inputImagem, validos);
        mostrarArquivos();
        mostrarMensagemArquivos(
            resultado.added.length === 1
                ? 'Imagem adicionada à fila.'
                : `${resultado.added.length} imagens adicionadas à fila.`,
            'success'
        );
    }

    function reorganizarFila(transformador) {
        const arquivos = transformador(Array.from(inputImagem.files || []));
        refreshInputFilesFromList(arquivos);
        mostrarArquivos();
    }

    function validarArquivos(arquivos) {
        const tiposPermitidos = ['image/jpeg', 'image/png', 'image/webp'];
        const arquivoInvalido = arquivos.find(file => !tiposPermitidos.includes(file.type) || file.size > 5 * 1024 * 1024);
        if (!arquivoInvalido) return true;

        const motivo = !tiposPermitidos.includes(arquivoInvalido.type)
            ? 'use JPG, PNG ou WEBP'
            : 'cada arquivo deve ter no máximo 5 MB';
        mostrarMensagemArquivos(`Não foi possível usar "${arquivoInvalido.name}": ${motivo}.`, 'danger');
        return false;
    }

    function restaurarEstadoDoFormulario() {
        const btnSubmit = document.getElementById('btn-submit');
        const areaProgresso = document.getElementById('area-progresso');
        const barra = document.getElementById('barra-progresso');
        const texto = document.getElementById('texto-progresso');

        btnSubmit.disabled = false;
        btnSubmit.classList.remove('disabled');
        areaProgresso.classList.add('d-none');
        barra.style.width = '0%';
        barra.setAttribute('aria-valuenow', '0');
        texto.innerText = '0%';
    }

    async function criarArquivoRotacionado(file, graus) {
        if (graus % 360 === 0) return file;

        const url = URL.createObjectURL(file);
        const image = await new Promise((resolve, reject) => {
            const img = new Image();
            img.onload = () => resolve(img);
            img.onerror = reject;
            img.src = url;
        });

        URL.revokeObjectURL(url);
        const canvas = document.createElement('canvas');
        const context = canvas.getContext('2d');
        if (!context) throw new Error('Não foi possível preparar a imagem para rotação.');

        const isVertical = Math.abs(graus) % 180 !== 0;
        canvas.width = isVertical ? image.height : image.width;
        canvas.height = isVertical ? image.width : image.height;

        context.translate(canvas.width / 2, canvas.height / 2);
        context.rotate((graus * Math.PI) / 180);
        context.drawImage(image, -image.width / 2, -image.height / 2);

        const formato = file.type || 'image/png';
        const blob = await new Promise((resolve, reject) => {
            canvas.toBlob(resultado => {
                if (resultado) {
                    resolve(resultado);
                } else {
                    reject(new Error('Não foi possível gerar a imagem rotacionada.'));
                }
            }, formato, 0.95);
        });
        return new File([blob], file.name, { type: formato, lastModified: Date.now() });
    }

    async function rotacionarImagem(index, sentido = 1) {
        const arquivos = Array.from(inputImagem.files);
        const arquivo = arquivos[index];
        if (!arquivo) return;

        const chaveArquivo = ToolboxFileQueue.fileKey(arquivo);
        const grauAtual = rotacoesPorArquivo.get(chaveArquivo) || 0;
        const novoGrau = (grauAtual + (sentido * 90) + 360) % 360;
        rotacoesPorArquivo.set(chaveArquivo, novoGrau);

        const itemAtual = listaArquivos.querySelectorAll('.image-file-item')[index];
        const imgAtual = itemAtual?.querySelector('img');
        if (imgAtual) imgAtual.style.transform = `rotate(${novoGrau}deg)`;
    }

    function reordenarArquivos(origem, destino) {
        ToolboxFileQueue.moveFile(inputImagem, origem, destino);
        rotacoesPorIndice.clear();
        mostrarArquivos();
    }

    function mostrarArquivos() {
        listaArquivos.innerHTML = '';
        atualizarResumo();

        if (!inputImagem.files.length) {
            listaArquivos.innerHTML = '<li class="list-group-item text-muted text-center bg-light mt-4" style="border: none;">Nenhuma imagem selecionada ainda.</li>';
            inputFalso.value = '';
            mostrarMensagemArquivos('Selecione imagens ou arraste arquivos para esta área.', 'muted');
            atualizarOrdemHidden();
            return;
        }

        inputFalso.value = `${inputImagem.files.length} ficheiro(s) selecionado(s)`;
        inputFalso.style.color = '#495057';

        Array.from(inputImagem.files).forEach((file, index) => {
            const li = document.createElement('li');
            li.className = 'image-file-item';
            li.draggable = true;
            li.dataset.index = index;
            li.addEventListener('dragstart', function () {
                indiceArrastado = Number(this.dataset.index);
                this.classList.add('shadow');
            });
            li.addEventListener('dragover', event => event.preventDefault());
            li.addEventListener('drop', function (event) {
                event.preventDefault();
                reordenarArquivos(indiceArrastado, Number(this.dataset.index));
            });
            li.addEventListener('dragend', function () {
                this.classList.remove('shadow');
                indiceArrastado = null;
            });

            const thumb = document.createElement('div');
            thumb.className = 'image-thumb';
            const img = document.createElement('img');
            img.src = URL.createObjectURL(file);
            img.alt = file.name;
            img.style.transform = `rotate(${rotacoesPorArquivo.get(ToolboxFileQueue.fileKey(file)) || 0}deg)`;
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
            tamanho.textContent = `Tamanho: ${formatarTamanhoArquivo(file.size)}`;

            const acciones = document.createElement('div');
            acciones.className = 'image-actions';
            const btRotacionar = document.createElement('button');
            btRotacionar.type = 'button';
            btRotacionar.className = 'btn btn-sm btn-outline-secondary';
            btRotacionar.title = 'Girar imagem';
            btRotacionar.setAttribute('aria-label', 'Girar imagem');
            btRotacionar.innerHTML = '<i class="fas fa-redo-alt"></i>';
            btRotacionar.addEventListener('click', async () => {
                try {
                    await rotacionarImagem(index, 1);
                } catch (error) {
                    mostrarMensagemArquivos(error.message || 'Não foi possível girar a imagem.', 'danger');
                }
            });

            const deleteBtn = document.createElement('button');
            deleteBtn.type = 'button';
            deleteBtn.className = 'image-delete-btn';
            deleteBtn.title = 'Remover imagem';
            deleteBtn.setAttribute('aria-label', 'Remover imagem');
            deleteBtn.innerHTML = '<i class="fa fa-trash"></i>';
            deleteBtn.addEventListener('click', function () {
                rotacoesPorArquivo.delete(ToolboxFileQueue.fileKey(file));
                ToolboxFileQueue.removeFileAt(inputImagem, index);
                mostrarArquivos();
            });

            acciones.append(btRotacionar, deleteBtn);
            meta.append(nomeWrap, tamanho, acciones);
            li.append(thumb, meta);
            listaArquivos.appendChild(li);
        });

        atualizarOrdemHidden();
    }

    window.limparArquivos = function () {
        formImgPdf.reset();
        rotacoesPorArquivo.clear();
        restaurarEstadoDoFormulario();
        atualizarOrdemHidden();
        mostrarArquivos();
        inputFalso.style.color = '#6c757d';
        mostrarMensagemArquivos('Fila limpa. Você pode selecionar novas imagens.', 'muted');
    };

    ordenarArquivos.addEventListener('click', () => {
        reorganizarFila(arquivos => arquivos.sort((a, b) => a.name.localeCompare(b.name, 'pt-BR')));
    });

    inverterArquivos.addEventListener('click', () => {
        reorganizarFila(arquivos => arquivos.reverse());
    });

    async function criarDadosDoFormulario() {
        const dados = new FormData(formImgPdf);
        dados.delete(inputImagem.name);

        for (const arquivo of Array.from(inputImagem.files || [])) {
            const graus = rotacoesPorArquivo.get(ToolboxFileQueue.fileKey(arquivo)) || 0;
            const arquivoFinal = await criarArquivoRotacionado(arquivo, graus);
            dados.append(inputImagem.name, arquivoFinal, arquivo.name);
        }

        return dados;
    }

    formImgPdf.addEventListener('submit', function (event) {
        if (!inputImagem.files.length) return;
        if (!validarArquivos(Array.from(inputImagem.files))) {
            event.preventDefault();
            return;
        }

        event.preventDefault();
        const btnSubmit = document.getElementById('btn-submit');
        const areaProgresso = document.getElementById('area-progresso');
        const barra = document.getElementById('barra-progresso');
        const texto = document.getElementById('texto-progresso');
        btnSubmit.disabled = true;
        btnSubmit.classList.add('disabled');
        areaProgresso.classList.remove('d-none');

        const etapas = [12, 32, 58, 82, 100];
        let indice = 0;
        const intervalo = setInterval(function () {
            if (indice >= etapas.length) {
                clearInterval(intervalo);
                setTimeout(async function () {
                    try {
                        const resposta = await fetch(formImgPdf.action, {
                            method: 'POST',
                            body: await criarDadosDoFormulario(),
                            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
                        });
                        if (!resposta.ok) throw new Error('O servidor não conseguiu gerar o PDF.');
                        const dados = await resposta.json();
                        if (!dados.redirect) throw new Error('A tela de resultado não foi localizada.');
                        window.location.assign(dados.redirect);
                    } catch (erro) {
                        alert(erro.message || 'Não foi possível gerar o PDF.');
                        restaurarEstadoDoFormulario();
                    }
                }, 400);
                return;
            }

            const valor = etapas[indice++];
            barra.style.width = `${valor}%`;
            barra.setAttribute('aria-valuenow', valor);
            texto.innerText = `${valor}%`;
        }, 350);
    });

    mostrarArquivos();
});
