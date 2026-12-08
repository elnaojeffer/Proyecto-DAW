document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (ev) => {
            const msg = form.getAttribute('data-confirm') || '¿Está seguro de realizar esta acción?';
            if (!window.confirm(msg)) {
                ev.preventDefault();
            }
        });
    });
});
