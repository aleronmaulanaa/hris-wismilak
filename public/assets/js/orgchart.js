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

    // Kepekaan zoom gestur: satu putaran wheel mouse (deltaY dibatasi ±10) setara langkah tombol (~10%).
    const WHEEL_ZOOM_SENSITIVITY = 0.01;
    const WHEEL_DELTA_LIMIT = 10;
    // Firefox bisa melaporkan deltaY dalam satuan baris (deltaMode 1), bukan piksel.
    const WHEEL_LINE_HEIGHT_PX = 16;

    // Skala diagram saat ini; hanya berlaku selama halaman terbuka.
    let zoomLevel = ZOOM_DEFAULT;
    // Skala saat gestur pinch Safari dimulai; event.scale Safari relatif terhadap titik awal ini.
    let gestureStartZoom = ZOOM_DEFAULT;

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

    // Dibulatkan 2 desimal agar penjumlahan 0.1 berulang tidak menghasilkan 0.7999999.
    function clampZoom(value) {
        return Math.min(ZOOM_MAX, Math.max(ZOOM_MIN, Math.round(value * 100) / 100));
    }

    function updateZoomControls() {
        $('#zoom-value').text(Math.round(zoomLevel * 100) + '%');
        $('[data-zoom="out"]').prop('disabled', zoomLevel <= ZOOM_MIN);
        $('[data-zoom="in"]').prop('disabled', zoomLevel >= ZOOM_MAX);
    }

    /*
     * Satu pintu untuk semua zoom (tombol & gestur). Titik (clientX, clientY) tetap di bawah
     * kursor: transform-origin diagram di kiri atas, jadi titik yang berjarak d piksel dari
     * pojok diagram bergeser d × (zoom baru - zoom lama); pergeseran itu dibalas lewat scroll.
     */
    function setZoom(value, clientX, clientY) {
        const container = document.getElementById('orgchart-container');
        const chart = container.querySelector('.orgchart');
        const chartRect = chart.getBoundingClientRect();
        const previousZoom = zoomLevel;

        zoomLevel = clampZoom(value);
        chart.style.transform = 'scale(' + zoomLevel + ')';

        const zoomChange = zoomLevel - previousZoom;
        container.scrollLeft += ((clientX - chartRect.left) / previousZoom) * zoomChange;
        container.scrollTop += ((clientY - chartRect.top) / previousZoom) * zoomChange;

        updateZoomControls();
    }

    // Zoom dari tombol berpusat di tengah area diagram yang sedang terlihat.
    function setZoomAtCenter(value) {
        const rect = document.getElementById('orgchart-container').getBoundingClientRect();

        setZoom(value, rect.left + rect.width / 2, rect.top + rect.height / 2);
    }

    function handleZoomClick() {
        const action = $(this).data('zoom');

        if (action === 'in') {
            setZoomAtCenter(zoomLevel + ZOOM_STEP);
        } else if (action === 'out') {
            setZoomAtCenter(zoomLevel - ZOOM_STEP);
        } else {
            setZoomAtCenter(ZOOM_DEFAULT);
        }
    }

    function normalizeWheelDelta(event) {
        const deltaPx = event.deltaMode === WheelEvent.DOM_DELTA_LINE ? event.deltaY * WHEEL_LINE_HEIGHT_PX : event.deltaY;

        return Math.max(-WHEEL_DELTA_LIMIT, Math.min(WHEEL_DELTA_LIMIT, deltaPx));
    }

    /*
     * Browser melaporkan pinch trackpad (Chrome/Edge/Firefox) sebagai event wheel dengan
     * ctrlKey = true; Ctrl + scroll mouse menghasilkan event yang sama. Tanpa ctrlKey berarti
     * scroll biasa, jadi event dibiarkan agar kontainer tetap menggulir.
     */
    function handleWheel(event) {
        if (!event.ctrlKey) {
            return;
        }

        // Mencegah browser ikut men-zoom seluruh halaman.
        event.preventDefault();
        setZoom(zoomLevel * Math.exp(-normalizeWheelDelta(event) * WHEEL_ZOOM_SENSITIVITY), event.clientX, event.clientY);
    }

    // Safari tidak mengirim wheel + ctrlKey untuk pinch, melainkan event gesture* miliknya sendiri.
    function handleGestureStart(event) {
        event.preventDefault();
        gestureStartZoom = zoomLevel;
    }

    function handleGestureChange(event) {
        event.preventDefault();
        setZoom(gestureStartZoom * event.scale, event.clientX, event.clientY);
    }

    // passive: false wajib agar preventDefault() bisa membatalkan zoom halaman bawaan browser.
    function bindZoomControls(container) {
        $('[data-zoom]').on('click', handleZoomClick);
        container.addEventListener('wheel', handleWheel, { passive: false });
        container.addEventListener('gesturestart', handleGestureStart, { passive: false });
        container.addEventListener('gesturechange', handleGestureChange, { passive: false });
    }

    function loadOrgChart() {
        const $container = $('#orgchart-container');

        $.get($container.data('url'))
            .done(function (response) {
                renderSummary(response.data);
                renderChart($container, response.data);
                App.hideLoading($container);
                // Kontrol zoom baru dipasang setelah elemen .orgchart ada di halaman.
                bindZoomControls($container[0]);
                updateZoomControls();
            })
            .fail(function () {
                $('#orgchart-summary').text('-');
                App.showLoadingError($container, LOAD_ERROR_MESSAGE);
                App.showToast(LOAD_ERROR_MESSAGE, 'error');
            });
    }

    loadOrgChart();
})(jQuery);
