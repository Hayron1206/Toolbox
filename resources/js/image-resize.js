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

    if (!fileInput || !previewImagem) return;

    let dimensaoOriginal = { largura: 1200, altura: 900 };

    function atualizarPreview() {
        const largura = Math.max(10, Number(larguraInput.value) || 10);
        const altura = Math.max(10, Number(alturaInput.value) || 10);
        larguraInput.value = largura;
        alturaInput.value = altura;
        larguraRange.value = largura;
        alturaRange.value = altura;
        dimensaoAtual.textContent = `${largura} × ${altura} px`;

        if (!previewImagem.src) return;
        const container = document.getElementById('previewContainer');
        const escala = Math.min((container.clientWidth - 32) / largura, (container.clientHeight - 32) / altura, 1);
        previewImagem.style.width = `${Math.max(100, largura * escala)}px`;
        previewImagem.style.height = `${Math.max(100, altura * escala)}px`;
        previewImagem.style.display = 'block';
    }

    function atualizarLimitesOriginais() {
        const maxLargura = Math.max(100, Math.min(5000, dimensaoOriginal.largura * 2));
        const maxAltura = Math.max(100, Math.min(5000, dimensaoOriginal.altura * 2));
        larguraInput.max = larguraRange.max = maxLargura;
        alturaInput.max = alturaRange.max = maxAltura;
        larguraInput.value = larguraRange.value = Math.min(Number(larguraInput.value || dimensaoOriginal.largura), maxLargura);
        alturaInput.value = alturaRange.value = Math.min(Number(alturaInput.value || dimensaoOriginal.altura), maxAltura);
    }

    function resetPreview() {
        previewImagem.classList.add('d-none');
        previewPlaceholder.classList.remove('d-none');
        previewImagem.removeAttribute('src');
        nomeArquivoSelecionado.classList.add('d-none');
        nomeArquivoSelecionado.textContent = 'Nenhum arquivo selecionado';
        dimensaoAtual.textContent = `${larguraInput.value || 1200} × ${alturaInput.value || 900} px`;
    }

    fileInput.addEventListener('change', function () {
        const arquivo = this.files && this.files[0];
        if (!arquivo) {
            resetPreview();
            return;
        }

        nomeArquivoSelecionado.textContent = `Arquivo selecionado: ${arquivo.name}`;
        nomeArquivoSelecionado.classList.remove('d-none');
        const leitor = new FileReader();
        leitor.onload = function (evento) {
            const img = new Image();
            img.onload = function () {
                dimensaoOriginal = { largura: img.naturalWidth, altura: img.naturalHeight };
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

    function sincronizarCampo(campo, range) {
        campo.addEventListener('input', function () {
            const valor = Math.max(10, Math.min(Number(this.value) || 10, Number(range.max || 5000)));
            this.value = range.value = valor;
            atualizarPreview();
        });
        range.addEventListener('input', function () {
            campo.value = this.value;
            atualizarPreview();
        });
    }

    sincronizarCampo(larguraInput, larguraRange);
    sincronizarCampo(alturaInput, alturaRange);
    atualizarLimitesOriginais();
    atualizarPreview();
});
