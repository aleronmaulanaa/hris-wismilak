/*
 * Halaman Statistik (US-02): pie chart gender dan bar chart departemen.
 * Data diambil via AJAX dari URL di atribut data-url setiap <canvas> (diisi route() di Blade).
 */
(function ($) {
    'use strict';

    // Nama variabel CSS palet (app.css); nilainya dibaca saat grafik digambar.
    const GENDER_COLOR_VARS = ['--brand-secondary', '--brand-accent'];
    const DEPARTEMEN_COLOR_VAR = '--brand-secondary';
    const TEXT_COLOR_VAR = '--text-main';
    const LOAD_ERROR_MESSAGE = 'Data grafik gagal dimuat. Silakan muat ulang halaman.';

    function applyChartTheme() {
        Chart.defaults.color = App.cssVar(TEXT_COLOR_VAR);
    }

    function loadChartData(canvas) {
        return $.get($(canvas).data('url')).then(function (response) {
            return response.data;
        });
    }

    function drawGenderChart(canvas, chartData) {
        new Chart(canvas, {
            type: 'pie',
            data: {
                labels: chartData.labels,
                datasets: [{ data: chartData.data, backgroundColor: GENDER_COLOR_VARS.map(App.cssVar) }],
            },
            options: {
                maintainAspectRatio: false,
                plugins: { legend: { position: 'bottom' } },
            },
        });
    }

    function drawDepartemenChart(canvas, chartData) {
        new Chart(canvas, {
            type: 'bar',
            data: {
                labels: chartData.labels,
                datasets: [
                    { label: 'Jumlah pegawai', data: chartData.data, backgroundColor: App.cssVar(DEPARTEMEN_COLOR_VAR) },
                ],
            },
            options: {
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                // Jumlah pegawai selalu bilangan bulat, jadi sumbu Y tidak menampilkan pecahan.
                scales: { y: { beginAtZero: true, ticks: { precision: 0 } } },
            },
        });
    }

    function renderChart(canvasId, drawChart) {
        const canvas = document.getElementById(canvasId);

        loadChartData(canvas)
            .done(function (chartData) {
                drawChart(canvas, chartData);
                App.hideLoading(canvas.parentElement);
            })
            .fail(function () {
                App.showLoadingError(canvas.parentElement, LOAD_ERROR_MESSAGE);
                App.showToast(LOAD_ERROR_MESSAGE, 'error');
            });
    }

    applyChartTheme();
    renderChart('gender-chart', drawGenderChart);
    renderChart('departemen-chart', drawDepartemenChart);
})(jQuery);
