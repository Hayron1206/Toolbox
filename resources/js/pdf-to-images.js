document.addEventListener('DOMContentLoaded', function () {
    const areaUpload = document.getElementById('areaUpload');
    const inputPdf = document.getElementById('pdfs');
    const txtNomeFicheiro = document.getElementById('nomeFicheiro');
    const formPdf = document.getElementById('formPdf');
    const btnSubmit = document.getElementById('btnSubmit');
    const areaLoading = document.getElementById('areaLoading');

    if (!areaUpload || !inputPdf || !formPdf) return;

    function atualizarInterface() {
        const numArquivos = inputPdf.files.length;
        if (numArquivos === 1) {
            txtNomeFicheiro.innerHTML = `<span class="text-success font-weight-bold"><i class="fas fa-check-circle"></i> ${inputPdf.files[0].name} pronto!</span>`;
        } else if (numArquivos > 1) {
            txtNomeFicheiro.innerHTML = `<span class="text-success font-weight-bold"><i class="fas fa-check-double"></i> ${numArquivos} PDFs selecionados!</span>`;
        } else {
            txtNomeFicheiro.textContent = 'Nenhum ficheiro selecionado (Máx: 20MB por PDF)';
        }
    }

    areaUpload.addEventListener('click', () => inputPdf.click());
    inputPdf.addEventListener('click', event => event.stopPropagation());
    inputPdf.addEventListener('change', atualizarInterface);
    areaUpload.addEventListener('dragover', event => {
        event.preventDefault();
        areaUpload.classList.add('dragover');
    });
    areaUpload.addEventListener('dragleave', () => areaUpload.classList.remove('dragover'));
    areaUpload.addEventListener('drop', event => {
        event.preventDefault();
        areaUpload.classList.remove('dragover');
        if (event.dataTransfer.files.length) {
            ToolboxFileQueue.setInputFiles(inputPdf, Array.from(event.dataTransfer.files));
            atualizarInterface();
        }
    });

    formPdf.addEventListener('submit', async function (event) {
        event.preventDefault();
        if (!inputPdf.files.length) return;

        btnSubmit.style.display = 'none';
        areaLoading.style.display = 'block';

        try {
            const response = await fetch(this.action, {
                method: 'POST',
                body: new FormData(this),
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            });
            const dados = await response.json().catch(() => ({}));
            if (!response.ok) {
                const errosValidacao = Object.values(dados.errors || {}).flat().join(' ');
                throw new Error(dados.message || errosValidacao || 'Ocorreu um erro no servidor.');
            }
            if (!dados.redirect) throw new Error('A tela de resultado não foi localizada.');
            window.location.assign(dados.redirect);
        } catch (error) {
            window.toolboxNotify?.('error', error.message, 'Não foi possível converter');
            areaLoading.style.display = 'none';
            btnSubmit.style.display = 'inline-block';
        }
    });
});
