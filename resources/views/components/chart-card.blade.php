@props(['title', 'subtitle', 'canvasId', 'url'])

{{-- Kartu berisi satu grafik Chart.js; URL data dibaca statistik.js dari data-url. --}}
<div class="card shadow-sm border-0 h-100">
    <div class="card-body">
        <h2 class="h6 mb-1">{{ $title }}</h2>
        <p class="small text-body-secondary mb-3">{{ $subtitle }}</p>
        <div class="chart-box">
            <canvas id="{{ $canvasId }}" data-url="{{ $url }}" aria-label="{{ $title }}" role="img"></canvas>
        </div>
    </div>
</div>
