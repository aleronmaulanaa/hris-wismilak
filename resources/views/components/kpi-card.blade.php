@props(['label', 'metric', 'hint'])

{{-- Kartu satu angka KPI; nilainya diisi dashboard.js berdasarkan data-metric. --}}
<div class="card shadow-sm border-0 h-100">
    <div class="card-body">
        <p class="small text-body-secondary mb-1">{{ $label }}</p>
        <p class="display-6 fw-semibold text-brand mb-1" data-metric="{{ $metric }}">-</p>
        <p class="small text-body-secondary mb-0">{{ $hint }}</p>
    </div>
</div>
