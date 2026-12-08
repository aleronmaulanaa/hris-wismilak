/*
 * Halaman Statistik (US-02): pie chart gender dan bar chart departemen.
 * Data diambil via AJAX dari URL di atribut data-url setiap <canvas> (diisi route() di Blade).
 */
(function ($) {
    'use strict';

    const GENDER_COLORS = ['#0d6efd', '#dc3545'];
    const DEPARTEMEN_COLOR = '#8b1d1d';
    const LOAD_ERROR_MESSAGE = 'Data grafik gagal dimuat. Silakan muat ulang halaman.';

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
                datasets: [{ data: chartData.data, backgroundColor: GENDER_COLORS }],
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
                datasets: [{ label: 'Jumlah pegawai', data: chartData.data, backgroundColor: DEPARTEMEN_COLOR }],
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
            })
            .fail(function () {
                App.showToast(LOAD_ERROR_MESSAGE, 'error');
            });
    }

    renderChart('gender-chart', drawGenderChart);
    renderChart('departemen-chart', drawDepartemenChart);
})(jQuery);
