@extends('layouts.app')

@section('title', 'Statistik Pegawai')

@section('content')
    <div class="mb-3">
        <h1 class="h4 mb-1">Statistik Pegawai</h1>
        <p class="text-body-secondary mb-0">Komposisi pegawai aktif per gender dan per departemen.</p>
    </div>

    <div class="row g-3">
        <div class="col-lg-5">
            <x-chart-card title="Pegawai per Gender" subtitle="Perbandingan Pria dan Wanita."
                          canvas-id="gender-chart" :url="route('statistik.gender')" />
        </div>
        <div class="col-lg-7">
            <x-chart-card title="Pegawai per Departemen" subtitle="Departemen tanpa pegawai tetap ditampilkan dengan 0."
                          canvas-id="departemen-chart" :url="route('statistik.departemen')" />
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset_v('assets/vendor/chartjs/chart.umd.min.js') }}"></script>
    <script src="{{ asset_v('assets/js/statistik.js') }}"></script>
@endpush
