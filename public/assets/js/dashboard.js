/*
 * Halaman Dashboard (US-04): kartu KPI, tabel & grafik per pertanyaan, tabel per departemen,
 * dan grafik keahlian. Semua data diambil sekali via AJAX dari data-url elemen #dashboard.
 */
(function ($) {
    'use strict';

    // Nama variabel CSS palet (app.css); nilainya dibaca saat grafik digambar.
    const BAR_COLOR_VAR = '--brand-secondary';
    const TEXT_COLOR_VAR = '--text-main';
    const TABLE_COLUMN_COUNT = 3;
    const EMPTY_VALUE = '-';
    const SCORE_DECIMALS = 2;
    const EMPTY_TABLE_MESSAGE = 'Belum ada data untuk ditampilkan.';
    const LOAD_ERROR_MESSAGE = 'Data dashboard gagal dimuat. Silakan muat ulang halaman.';

    function applyChartTheme() {
        Chart.defaults.color = App.cssVar(TEXT_COLOR_VAR);
    }

    // Nilai null berarti belum ada pegawai yang mengisi kuis, jadi ditampilkan "-" bukan 0.
    function formatScore(score) {
        return score === null ? EMPTY_VALUE : score.toFixed(SCORE_DECIMALS);
    }

    function renderKpi(kpi) {
        $('[data-metric="perfect_total"]').text(kpi.perfect_total);
        $('[data-metric="average_score"]').text(formatScore(kpi.average_score));
        $('[data-metric="pegawai_total"]').text(kpi.pegawai_total);
    }

    // Isi sel memakai .text() agar teks dari database tidak ditafsirkan sebagai HTML.
    function createRow(cells) {
        const $row = $('<tr>');

        cells.forEach(function (cell) {
            $('<td>').text(cell.text).addClass(cell.className || '').appendTo($row);
        });

        return $row;
    }

    // Satu baris pesan selebar tabel, dipakai saat data kosong atau gagal dimuat.
    function createMessageRow(message) {
        return $('<tr>').append(
            $('<td>', { colspan: TABLE_COLUMN_COUNT, class: 'empty-state', text: message }),
        );
    }

    function fillTable(selector, rows) {
        $(selector).empty().append(rows.length > 0 ? rows : createMessageRow(EMPTY_TABLE_MESSAGE));
    }

    function renderQuestionTable(questions) {
        const rows = questions.map(function (question, index) {
            return createRow([
                { text: index + 1 },
                { text: question.question },
                { text: question.correct_total, className: 'text-end' },
            ]);
        });

        fillTable('#question-table', rows);
    }

    function renderDepartemenTable(departemen) {
        const rows = departemen.map(function (item) {
            return createRow([
                { text: item.name },
                { text: item.pegawai_total, className: 'text-end' },
                { text: formatScore(item.average_score), className: 'text-end' },
            ]);
        });

        fillTable('#departemen-table', rows);
    }

    function drawBarChart(canvasId, labels, data, label) {
        const canvas = document.getElementById(canvasId);

        new Chart(canvas, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{ label: label, data: data, backgroundColor: App.cssVar(BAR_COLOR_VAR) }],
            },
            options: {
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                // Jumlah pegawai selalu bilangan bulat, jadi sumbu Y tidak menampilkan pecahan.
                scales: { y: { beginAtZero: true, ticks: { precision: 0 } } },
            },
        });
        App.hideLoading(canvas.parentElement);
    }

    // Saat gagal, tabel & grafik menampilkan pesan error agar tidak terus terlihat "memuat".
    function renderLoadError() {
        $('#dashboard-scope').text(EMPTY_VALUE);
        $('[data-metric]').text(EMPTY_VALUE);
        $('#question-table, #departemen-table').empty().append(createMessageRow(LOAD_ERROR_MESSAGE));
        $('.chart-box').each(function () {
            App.showLoadingError(this, LOAD_ERROR_MESSAGE);
        });
        App.showToast(LOAD_ERROR_MESSAGE, 'error');
    }

    function renderDashboard(dashboard) {
        $('#dashboard-scope').text(dashboard.scope.label);
        renderKpi(dashboard.kpi);
        renderQuestionTable(dashboard.questions);
        renderDepartemenTable(dashboard.departemen);

        // Label grafik memakai nomor soal (Q1, Q2, ...) karena teks pertanyaan terlalu panjang untuk sumbu X.
        drawBarChart(
            'question-chart',
            dashboard.questions.map(function (question, index) {
                return 'Q' + (index + 1);
            }),
            dashboard.questions.map(function (question) {
                return question.correct_total;
            }),
            'Pegawai benar',
        );
        drawBarChart('keahlian-chart', dashboard.keahlian.labels, dashboard.keahlian.data, 'Jumlah pegawai');
    }

    function loadDashboard() {
        $.get($('#dashboard').data('url'))
            .done(function (response) {
                renderDashboard(response.data);
            })
            .fail(renderLoadError);
    }

    applyChartTheme();
    loadDashboard();
})(jQuery);
