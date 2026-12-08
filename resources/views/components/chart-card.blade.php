@props(['title', 'subtitle', 'canvasId', 'url' => null])

{{-- Kartu berisi satu grafik Chart.js; jika ada, URL data dibaca JS halaman dari data-url. --}}
<div class="card card-hover shadow-sm border-0 h-100">
    <div class="card-body">
        <h2 class="h6 mb-1">{{ $title }}</h2>
        <p class="small text-body-secondary mb-3">{{ $subtitle }}</p>
        <div class="chart-box">
            <canvas id="{{ $canvasId }}" @if ($url) data-url="{{ $url }}" @endif aria-label="{{ $title }}" role="img"></canvas>
            <x-loading-overlay label="Memuat grafik..." />
        </div>
    </div>
</div>
