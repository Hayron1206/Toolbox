document.addEventListener('DOMContentLoaded', function () {
    const fileInput = document.getElementById('arquivos-hash');
    const fileCount = document.getElementById('hash-file-count');

    if (!fileInput || !fileCount) return;

    fileInput.addEventListener('change', function () {
        const count = fileInput.files.length;
        const arquivo = count === 1 ? 'arquivo' : 'arquivos';
        const selecionado = count === 1 ? 'selecionado' : 'selecionados';

        fileCount.textContent = `${count} ${arquivo} ${selecionado}`;
    });
});
