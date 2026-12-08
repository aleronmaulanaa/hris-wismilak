/*
 * Setup global untuk semua halaman: header AJAX, helper notifikasi (toast), helper tombol
 * "sedang memproses", dan pembaca warna palet dari variabel CSS.
 */
(function ($) {
    'use strict';

    const TOAST_DELAY_MS = 3000;

    const TOAST_CLASSES = {
        success: 'text-bg-brand',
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

    // Warna grafik dibaca dari :root di app.css agar palet cukup diatur di satu tempat.
    function cssVar(name) {
        return getComputedStyle(document.documentElement).getPropertyValue(name).trim();
    }

    /*
     * Tombol dinonaktifkan dan diberi spinner selama proses berjalan untuk mencegah klik ganda.
     * Label asli disimpan di data-original-label agar bisa dikembalikan setelah proses selesai.
     */
    function setButtonLoading($button, isLoading, loadingLabel) {
        if (isLoading) {
            $button.data('originalLabel', $button.text());
            $button
                .prop('disabled', true)
                .attr('aria-busy', 'true')
                .empty()
                .append($('<span>', { class: 'spinner-border spinner-border-sm', 'aria-hidden': 'true' }))
                .append(document.createTextNode(loadingLabel));

            return;
        }

        $button.prop('disabled', false).removeAttr('aria-busy').text($button.data('originalLabel'));
    }

    // Lapisan "memuat" (komponen loading-overlay) disembunyikan setelah konten di dalam wadah siap.
    function hideLoading(container) {
        $(container).find('[data-loading-overlay]').addClass('is-hidden').attr('aria-hidden', 'true');
    }

    // Saat gagal, spinner dihapus dan teks overlay diganti pesan error agar area tidak kosong.
    function showLoadingError(container, message) {
        const $overlay = $(container).find('[data-loading-overlay]');

        $overlay.find('.spinner-border').remove();
        $overlay.find('[data-loading-text]').text(message);
    }

    // Form biasa (non-AJAX) bertanda data-loading-form, mis. login, menampilkan spinner saat dikirim.
    function bindLoadingForms() {
        $('form[data-loading-form]').on('submit', function () {
            const $button = $(this).find('[type="submit"]');

            setButtonLoading($button, true, $button.data('loadingLabel'));
        });

        // Halaman yang dipulihkan dari cache tombol Back tidak dimuat ulang, jadi tombol diaktifkan kembali.
        window.addEventListener('pageshow', function (event) {
            if (event.persisted) {
                $('form[data-loading-form] [aria-busy="true"]').each(function () {
                    setButtonLoading($(this), false);
                });
            }
        });
    }

    setupAjax();
    bindLoadingForms();

    // Diekspos agar file JS per halaman bisa memanggil App.showToast('Pesan', 'success'), dsb.
    window.App = {
        showToast: showToast,
        cssVar: cssVar,
        setButtonLoading: setButtonLoading,
        hideLoading: hideLoading,
        showLoadingError: showLoadingError,
    };
})(jQuery);
