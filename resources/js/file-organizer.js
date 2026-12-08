document.addEventListener('DOMContentLoaded', function () {
    const fileInput = document.getElementById('arquivos-organizador');
    const groupingSelect = document.getElementById('agrupamento-organizador');
    const preview = document.getElementById('organizador-preview');
    const total = document.getElementById('organizador-total');
    const groupsContainer = document.getElementById('organizador-grupos');
    const metadataContainer = document.getElementById('organizador-metadata');

    if (!fileInput || !groupingSelect || !preview || !total || !groupsContainer || !metadataContainer) return;

    let arquivosEmFila = Array.from(fileInput.files || []);

    function extensionFor(filename) {
        const dot = filename.lastIndexOf('.');
        const extension = dot >= 0 ? filename.slice(dot + 1).toLowerCase() : '';

        return extension.replace(/[^a-z0-9]+/g, '');
    }

    function folderKey(extension) {
        return extension ? `ext_${extension}` : 'sem_extensao';
    }

    function fileDate(file) {
        if (!file.lastModified) return '';

        const date = new Date(file.lastModified);
        if (Number.isNaN(date.getTime())) return '';

        const year = date.getFullYear();
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const day = String(date.getDate()).padStart(2, '0');

        return `${year}-${month}-${day}`;
    }

    function initialGroup(filename) {
        const firstCharacter = Array.from(filename)[0] || '';
        const normalized = firstCharacter.normalize('NFD').replace(/\p{Diacritic}/gu, '').toUpperCase();

        if (/^[A-Z]$/.test(normalized)) return normalized;
        if (/^[0-9]$/.test(firstCharacter)) return '0-9';

        return 'outros';
    }

    function groupForFile(file, groupBy) {
        const extension = extensionFor(file.name);

        if (groupBy === 'category') {
            const categories = {
                imagens: ['avif', 'bmp', 'gif', 'jpeg', 'jpg', 'png', 'svg', 'tif', 'tiff', 'webp'],
                documentos: ['csv', 'doc', 'docx', 'odt', 'pdf', 'ppt', 'pptx', 'rtf', 'txt', 'xls', 'xlsx'],
                audio: ['aac', 'flac', 'm4a', 'mp3', 'ogg', 'wav', 'wma'],
                video: ['avi', 'm4v', 'mkv', 'mov', 'mp4', 'mpeg', 'mpg', 'webm', 'wmv'],
                compactados: ['7z', 'gz', 'rar', 'tar', 'zip'],
            };
            const category = Object.keys(categories).find((name) => categories[name].includes(extension)) || 'outros';
            const labels = {
                imagens: 'Imagens',
                documentos: 'Documentos',
                audio: 'Áudio',
                video: 'Vídeo',
                compactados: 'Arquivos compactados',
                outros: 'Outros',
            };

            return { key: `categoria_${category}`, label: labels[category], folder: category };
        }

        if (groupBy === 'date') {
            const date = fileDate(file);

            return {
                key: date ? `data_${date.replace(/-/g, '_')}` : 'data_sem_data',
                label: date ? `Modificado em ${date}` : 'Sem data de modificação',
                folder: date || 'sem_data',
                date,
            };
        }

        if (groupBy === 'initial_letter') {
            const initial = initialGroup(file.name);
            const folderKey = initial === '0-9' ? 'letra_0_9' : `letra_${initial}`;

            return {
                key: folderKey,
                label: initial === '0-9' ? 'Números' : initial === 'outros' ? 'Outros' : `Letra ${initial}`,
                folder: initial,
            };
        }

        return {
            key: folderKey(extension),
            label: extension || 'sem extensão',
            folder: extension || 'sem_extensao',
        };
    }

    function updatePreview() {
        const files = Array.from(fileInput.files);
        const foldersExistentes = new Map(
            Array.from(groupsContainer.querySelectorAll('[data-folder-key]'))
                .map((input) => [input.dataset.folderKey, input.value])
        );
        groupsContainer.replaceChildren();
        metadataContainer.replaceChildren();

        if (files.length === 0) {
            preview.classList.add('d-none');
            return;
        }

        preview.classList.remove('d-none');
        total.textContent = `${files.length} ${files.length === 1 ? 'arquivo selecionado' : 'arquivos selecionados'}.`;

        const groupBy = groupingSelect.value;
        const groups = new Map();
        files.forEach((file, index) => {
            const group = groupForFile(file, groupBy);

            if (!groups.has(group.key)) {
                groups.set(group.key, { ...group, files: [] });
            }

            groups.get(group.key).files.push(file);

            if (groupBy === 'date') {
                const dateInput = document.createElement('input');
                dateInput.type = 'hidden';
                dateInput.name = 'datas_arquivo[]';
                dateInput.value = group.date || '';
                dateInput.dataset.fileIndex = String(index);
                metadataContainer.appendChild(dateInput);
            }
        });

        groups.forEach(({ key, label, folder, files: groupedFiles }) => {
            const section = document.createElement('section');
            section.className = 'card card-outline card-primary mb-3';

            const body = document.createElement('div');
            body.className = 'card-body';

            const heading = document.createElement('h6');
            heading.className = 'font-weight-bold';
            heading.textContent = `${label} — ${groupedFiles.length} ${groupedFiles.length === 1 ? 'arquivo' : 'arquivos'}`;
            body.appendChild(heading);

            const list = document.createElement('ul');
            list.className = 'mb-3 pl-3';
            groupedFiles.forEach((file) => {
                const item = document.createElement('li');
                item.textContent = file.name;
                list.appendChild(item);
            });
            body.appendChild(list);

            const formGroup = document.createElement('div');
            formGroup.className = 'form-group mb-0';

            const folderLabel = document.createElement('label');
            const inputId = `organizador-pasta-${key}`;
            folderLabel.htmlFor = inputId;
            folderLabel.textContent = 'Nome da pasta no ZIP';

            const folderInput = document.createElement('input');
            folderInput.type = 'text';
            folderInput.className = 'form-control';
            folderInput.id = inputId;
            folderInput.name = `pastas[${key}]`;
            folderInput.maxLength = 50;
            folderInput.required = true;
            folderInput.dataset.folderKey = key;
            folderInput.value = foldersExistentes.get(key) || folder;

            formGroup.append(folderLabel, folderInput);
            body.appendChild(formGroup);
            section.appendChild(body);
            groupsContainer.appendChild(section);
        });
    }

    fileInput.addEventListener('change', function () {
        const novosArquivos = Array.from(fileInput.files || []);
        window.ToolboxFileQueue.setInputFiles(fileInput, arquivosEmFila);
        arquivosEmFila = window.ToolboxFileQueue.appendUniqueFiles(fileInput, novosArquivos).files;
        updatePreview();
    });

    groupingSelect.addEventListener('change', updatePreview);
});
