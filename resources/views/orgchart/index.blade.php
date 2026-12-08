@extends('layouts.app')

@section('title', 'Struktur Organisasi')

@push('styles')
    <link rel="stylesheet" href="{{ asset_v('assets/vendor/orgchart/jquery.orgchart.min.css') }}">
    <link rel="stylesheet" href="{{ asset_v('assets/css/orgchart.css') }}">
@endpush

@section('content')
    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                <div>
                    <h1 class="h4 mb-1">Struktur Organisasi</h1>
                    <p class="text-body-secondary mb-0" id="orgchart-summary">Memuat data...</p>
                </div>

                {{-- Legenda warna node; kelas org-level-N sama dengan yang dipakai orgchart.js. --}}
                <ul class="list-inline small mb-0 orgchart-legend" aria-label="Legenda level jabatan">
                    @foreach ($levelLabels as $level => $label)
                        <li class="list-inline-item">
                            <span class="legend-swatch org-level-{{ $level }}"></span>{{ $label }}
                        </li>
                    @endforeach
                </ul>
            </div>

            <p class="small text-body-secondary mb-2">Geser untuk memindahkan diagram, gunakan scroll mouse untuk zoom.</p>
            <div id="orgchart-container" data-url="{{ route('struktur-organisasi.data') }}"></div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset_v('assets/vendor/orgchart/jquery.orgchart.min.js') }}"></script>
    <script src="{{ asset_v('assets/js/orgchart.js') }}"></script>
@endpush
