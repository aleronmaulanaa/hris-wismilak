/*
 * Halaman Dashboard (US-04): kartu KPI, tabel & grafik per pertanyaan, tabel per departemen,
 * dan grafik keahlian. Semua data diambil sekali via AJAX dari data-url elemen #dashboard.
 */
(function ($) {
    'use strict';

    const BAR_COLOR = '#8b1d1d';
    const EMPTY_VALUE = '-';
    const SCORE_DECIMALS = 2;
    const LOAD_ERROR_MESSAGE = 'Data dashboard gagal dimuat. Silakan muat ulang halaman.';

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

    function renderQuestionTable(questions) {
        const rows = questions.map(function (question, index) {
            return createRow([
                { text: index + 1 },
                { text: question.question },
                { text: question.correct_total, className: 'text-end' },
            ]);
        });

        $('#question-table').empty().append(rows);
    }

    function renderDepartemenTable(departemen) {
        const rows = departemen.map(function (item) {
            return createRow([
                { text: item.name },
                { text: item.pegawai_total, className: 'text-end' },
                { text: formatScore(item.average_score), className: 'text-end' },
            ]);
        });

        $('#departemen-table').empty().append(rows);
    }

    function drawBarChart(canvasId, labels, data, label) {
        new Chart(document.getElementById(canvasId), {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{ label: label, data: data, backgroundColor: BAR_COLOR }],
            },
            options: {
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                // Jumlah pegawai selalu bilangan bulat, jadi sumbu Y tidak menampilkan pecahan.
                scales: { y: { beginAtZero: true, ticks: { precision: 0 } } },
            },
        });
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
            .fail(function () {
                $('#dashboard-scope').text(EMPTY_VALUE);
                App.showToast(LOAD_ERROR_MESSAGE, 'error');
            });
    }

    loadDashboard();
})(jQuery);
