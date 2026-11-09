document.addEventListener('DOMContentLoaded', function () {
    const inputPdf = document.getElementById('pdfs');
    const formPdf = document.getElementById('formPdf');
    const btnSubmit = document.getElementById('btnSubmit');
    const areaLoading = document.getElementById('areaLoading');

    if (!inputPdf || !formPdf) return;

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
