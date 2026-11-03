(function () {
    const toast = window.Swal
        ? window.Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 5000,
            timerProgressBar: true,
        })
        : null;

    window.toolboxNotify = function (type, message, title) {
        if (toast) {
            toast.fire({
                icon: type || 'info',
                title: title || message || 'Aviso',
                text: title ? (message || '') : '',
            });
            return;
        }

        console.error('[Toolbox notification]', message || title || 'Aviso');
    };

    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('[data-system-notification]').forEach(function (notification) {
            const message = notification.textContent.trim();
            const title = notification.dataset.title || 'Aviso';

            if (message) {
                window.toolboxNotify(notification.dataset.type || 'info', message, title);
            }

            notification.remove();
        });
    });
})();
