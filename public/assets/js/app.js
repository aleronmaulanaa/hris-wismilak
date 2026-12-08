/*
 * Setup global untuk semua halaman: header AJAX dan helper notifikasi (toast).
 */
(function ($) {
    'use strict';

    const TOAST_DELAY_MS = 3000;

    const TOAST_CLASSES = {
        success: 'text-bg-success',
        error: 'text-bg-danger',
        info: 'text-bg-primary',
    };

    // Token CSRF diambil dari <meta> agar POST/PUT/DELETE via AJAX lolos VerifyCsrfToken,
    // dan Accept JSON agar Laravel mengembalikan error (401/422) dalam format JSON.
    function setupAjax() {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                Accept: 'application/json',
            },
        });
    }

    function createToastElement(message, type) {
        const template = document.getElementById('toast-template');
        const toastElement = template.content.firstElementChild.cloneNode(true);

        toastElement.classList.add(TOAST_CLASSES[type] || TOAST_CLASSES.info);
        toastElement.querySelector('.toast-body').textContent = message;

        return toastElement;
    }

    function showToast(message, type) {
        const toastElement = createToastElement(message, type);

        document.getElementById('toast-container').appendChild(toastElement);
        toastElement.addEventListener('hidden.bs.toast', function () {
            toastElement.remove();
        });

        new bootstrap.Toast(toastElement, { delay: TOAST_DELAY_MS }).show();
    }

    setupAjax();

    // Diekspos agar file JS per halaman bisa memanggil App.showToast('Pesan', 'success').
    window.App = {
        showToast: showToast,
    };
})(jQuery);
