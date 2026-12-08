document.addEventListener('DOMContentLoaded', function () {
    const fileInput = document.getElementById('pdf');
    const fileLabel = fileInput?.closest('.custom-file')?.querySelector('.custom-file-label');

    if (!fileInput || !fileLabel) return;

    const placeholder = fileLabel.textContent.trim();
    fileInput.addEventListener('change', function () {
        fileLabel.textContent = fileInput.files.length ? fileInput.files[0].name : placeholder;
    });
});
