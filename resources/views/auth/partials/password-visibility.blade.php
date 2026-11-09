<script>
    document.querySelectorAll('[data-password-toggle]').forEach(function (button) {
        button.addEventListener('click', function () {
            const input = button.closest('.input-group')?.querySelector('input');
            const icon = button.querySelector('i');
            if (!input || !icon) return;

            const mostrar = input.type === 'password';
            input.type = mostrar ? 'text' : 'password';
            button.setAttribute('aria-pressed', String(mostrar));
            button.setAttribute('aria-label', mostrar ? 'Ocultar senha' : 'Mostrar senha');
            button.title = mostrar ? 'Ocultar senha' : 'Mostrar senha';
            icon.classList.toggle('fa-eye', !mostrar);
            icon.classList.toggle('fa-eye-slash', mostrar);
        });
    });
</script>
