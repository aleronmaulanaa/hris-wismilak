/*
 * Halaman Struktur Organisasi (US-03): diagram tim Manager yang sedang login.
 * Data tree diambil via AJAX dari data-url #orgchart-container (diisi route() di Blade).
 */
(function ($) {
    'use strict';

    // Mulai tingkat ke-2 (bawahan), node disusun vertikal agar 19-22 bawahan tetap terbaca.
    const VERTICAL_LEVEL = 2;
    const LOAD_ERROR_MESSAGE = 'Struktur organisasi gagal dimuat. Silakan muat ulang halaman.';

    const ZOOM_MIN = 0.5;
    const ZOOM_MAX = 1.5;
    const ZOOM_STEP = 0.1;
    const ZOOM_DEFAULT = 1;

    // Skala diagram saat ini; hanya berlaku selama halaman terbuka.
    let zoomLevel = ZOOM_DEFAULT;

    // Isi node dibuat lewat .text() agar nama dari database tidak dieksekusi sebagai HTML.
    function buildNodeContent(node) {
        return $('<div>', { class: 'org-node' }).append(
            $('<div>', { class: 'org-node-name', text: node.name }),
            $('<div>', { class: 'org-node-title', text: node.title }),
            $('<div>', { class: 'org-node-dept', text: node.dept }),
        );
    }

    // Plugin OrgChart menimpa field "level" dengan kedalaman tree, jadi level jabatan dari server
    // diubah dulu menjadi field "className" (fitur bawaan plugin) sebelum diagram dirender.
    function applyLevelClassNames(node) {
        node.className = 'org-level-' + node.level;
        node.children.forEach(applyLevelClassNames);

        return node;
    }

    function renderSummary(tree) {
        $('#orgchart-summary').text(
            'Departemen ' + tree.dept + ' - ' + tree.name + ' dengan ' + tree.children.length + ' bawahan langsung.',
        );
    }

    function renderChart($container, tree) {
        $container.orgchart({
            data: applyLevelClassNames(tree),
            nodeTemplate: buildNodeContent,
            verticalLevel: VERTICAL_LEVEL,
            // Zoom & pan bawaan plugin dimatikan: zoom lewat wheel menghalangi scroll, dan pan
            // memakai CSS transform yang sama dengan tombol zoom sehingga saling menimpa.
            pan: false,
            zoom: false,
        });
    }

    // Dibulatkan 1 desimal agar penjumlahan 0.1 berulang tidak menghasilkan 0.7999999.
    function clampZoom(value) {
        return Math.min(ZOOM_MAX, Math.max(ZOOM_MIN, Math.round(value * 10) / 10));
    }

    function applyZoom(value) {
        zoomLevel = clampZoom(value);

        $('#orgchart-container .orgchart').css('transform', 'scale(' + zoomLevel + ')');
        $('#zoom-value').text(Math.round(zoomLevel * 100) + '%');
        $('[data-zoom="out"]').prop('disabled', zoomLevel <= ZOOM_MIN);
        $('[data-zoom="in"]').prop('disabled', zoomLevel >= ZOOM_MAX);
    }

    function handleZoomClick() {
        const action = $(this).data('zoom');

        if (action === 'in') {
            applyZoom(zoomLevel + ZOOM_STEP);
        } else if (action === 'out') {
            applyZoom(zoomLevel - ZOOM_STEP);
        } else {
            applyZoom(ZOOM_DEFAULT);
        }
    }

    function loadOrgChart() {
        const $container = $('#orgchart-container');

        $.get($container.data('url'))
            .done(function (response) {
                renderSummary(response.data);
                renderChart($container, response.data);
                applyZoom(ZOOM_DEFAULT);
            })
            .fail(function () {
                App.showToast(LOAD_ERROR_MESSAGE, 'error');
            });
    }

    $('[data-zoom]').on('click', handleZoomClick);
    loadOrgChart();
})(jQuery);
