/*
 * Halaman Struktur Organisasi (US-03): diagram tim Manager yang sedang login.
 * Data tree diambil via AJAX dari data-url #orgchart-container (diisi route() di Blade).
 */
(function ($) {
    'use strict';

    // Mulai tingkat ke-2 (bawahan), node disusun vertikal agar 19-22 bawahan tetap terbaca.
    const VERTICAL_LEVEL = 2;
    const LOAD_ERROR_MESSAGE = 'Struktur organisasi gagal dimuat. Silakan muat ulang halaman.';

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
            pan: true,
            zoom: true,
        });
    }

    function loadOrgChart() {
        const $container = $('#orgchart-container');

        $.get($container.data('url'))
            .done(function (response) {
                renderSummary(response.data);
                renderChart($container, response.data);
            })
            .fail(function () {
                App.showToast(LOAD_ERROR_MESSAGE, 'error');
            });
    }

    loadOrgChart();
})(jQuery);
