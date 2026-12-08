@props(['label' => 'Memuat data...'])

{{-- Lapisan "memuat" di atas area grafik/diagram; disembunyikan oleh App.hideLoading() di app.js. --}}
<div class="loading-overlay" data-loading-overlay role="status">
    <div class="spinner-border text-brand" aria-hidden="true"></div>
    <span class="small" data-loading-text>{{ $label }}</span>
</div>
