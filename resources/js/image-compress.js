document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('form-img-comp');
    const inputReal = document.getElementById('imagem');
    const inputFalso = document.getElementById('input-falso-texto');
    const info = document.getElementById('tamanho-info');
    const qualidade = document.getElementById('qualidade');
    const valorQualidade = document.getElementById('valor-qualidade');

    if (!form || !inputReal) return;

    function mostrarArquivo() {
        if (!inputReal.files || inputReal.files.length === 0) {
            inputFalso.value = '';
            info.innerText = '';
            inputFalso.style.color = '#6c757d';
            return;
        }

        const arquivo = inputReal.files[0];
        inputFalso.value = arquivo.name;
        inputFalso.style.color = '#495057';
        info.innerHTML = `<i class="fas fa-info-circle"></i> Tamanho original: ${(arquivo.size / (1024 * 1024)).toFixed(2)} MB`;
    }

    window.limparArquivos = function () {
        form.reset();
        mostrarArquivo();
        valorQualidade.innerText = '60';
    };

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
});
