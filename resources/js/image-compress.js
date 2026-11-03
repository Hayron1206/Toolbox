document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('form-img-comp');
    const inputReal = document.getElementById('imagem');
    const inputFalso = document.getElementById('input-falso-texto');
    const info = document.getElementById('tamanho-info');
    const qualidade = document.getElementById('qualidade');
    const valorQualidade = document.getElementById('valor-qualidade');
    const modoLote = document.getElementById('modo-lote');
    const textoBotao = document.getElementById('texto-botao-comprimir');
    const rotuloImagem = document.getElementById('rotulo-imagem');

    if (!form || !inputReal) return;

    function atualizarModo() {
        inputReal.multiple = modoLote.checked;
        inputReal.name = modoLote.checked ? 'imagens[]' : 'imagem';
        inputReal.accept = modoLote.checked ? '.jpg,.jpeg,.png,.webp' : '.jpg,.jpeg,.png,.webp';
        rotuloImagem.innerText = modoLote.checked ? 'Escolha as imagens a comprimir' : 'Escolha a imagem a comprimir';
        textoBotao.innerText = modoLote.checked ? 'Comprimir lote e Baixar ZIP' : 'Comprimir e Baixar';
        inputFalso.placeholder = modoLote.checked
            ? 'Clique para selecionar várias imagens...'
            : 'Clique para selecionar uma imagem do PC...';
        mostrarArquivo();
    }

    function mostrarArquivo() {
        if (!inputReal.files || inputReal.files.length === 0) {
            inputFalso.value = '';
            info.innerText = '';
            inputFalso.style.color = '#6c757d';
            return;
        }

        const arquivos = Array.from(inputReal.files);
        const arquivo = arquivos[0];
        const tamanhoTotal = arquivos.reduce((total, item) => total + item.size, 0);
        inputFalso.value = modoLote.checked && arquivos.length > 1
            ? `${arquivos.length} imagens selecionadas`
            : arquivo.name;
        inputFalso.style.color = '#495057';
        info.innerHTML = `<i class="fas fa-info-circle"></i> ${modoLote.checked ? 'Tamanho total' : 'Tamanho original'}: ${(tamanhoTotal / (1024 * 1024)).toFixed(2)} MB`;
    }

    window.limparArquivos = function () {
        form.reset();
        atualizarModo();
        mostrarArquivo();
        valorQualidade.innerText = '60';
    };

    modoLote.addEventListener('change', function () {
        inputReal.value = '';
        atualizarModo();
    });
    inputReal.addEventListener('change', mostrarArquivo);
    qualidade.addEventListener('input', function () {
        valorQualidade.innerText = this.value;
    });

    form.addEventListener('submit', function (event) {
        if (!inputReal.files.length) return;

        event.preventDefault();
        const btnSubmit = document.getElementById('btn-submit');
        const areaProgresso = document.getElementById('area-progresso');
        const barra = document.getElementById('barra-progresso');
        const texto = document.getElementById('texto-progresso');
        btnSubmit.classList.add('d-none');
        areaProgresso.classList.remove('d-none');

        let width = 0;
        const intervalo = setInterval(function () {
            width = Math.min(90, width + Math.floor(Math.random() * 20) + 10);
            barra.style.width = `${width}%`;
            barra.setAttribute('aria-valuenow', width);
            texto.innerText = `${width}%`;
            if (width >= 90) clearInterval(intervalo);
        }, 300);

        setTimeout(function () {
            clearInterval(intervalo);
            barra.style.width = '100%';
            barra.setAttribute('aria-valuenow', '100');
            texto.innerText = 'Concluído!';

            setTimeout(function () {
                btnSubmit.classList.remove('d-none');
                areaProgresso.classList.add('d-none');
                barra.style.width = '0%';
                barra.setAttribute('aria-valuenow', '0');
                texto.innerText = '0%';
                form.submit();
            }, 300);
        }, 3000);
    });

    atualizarModo();
});
