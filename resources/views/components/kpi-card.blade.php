@props(['label', 'metric', 'hint'])

{{-- Kartu satu angka KPI; nilainya diisi dashboard.js berdasarkan data-metric (placeholder tampil selama memuat). --}}
<div class="card card-hover kpi-card shadow-sm border-0 h-100">
    <div class="card-body">
        <p class="small text-body-secondary mb-1">{{ $label }}</p>
        <p class="display-6 fw-semibold text-brand mb-1 placeholder-glow" data-metric="{{ $metric }}">
            <span class="placeholder col-5 rounded"></span>
        </p>
        <p class="small text-body-secondary mb-0">{{ $hint }}</p>
    </div>
</div>
