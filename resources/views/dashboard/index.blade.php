@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="mb-3" id="dashboard" data-url="{{ route('dashboard.data') }}">
        <h1 class="h4 mb-1">Dashboard Analitik Kuis & Keahlian</h1>
        <p class="text-body-secondary mb-0">Cakupan: <span id="dashboard-scope">Memuat data...</span></p>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-md-4">
            <x-kpi-card label="Pegawai Nilai 100" metric="perfect_total" hint="Menjawab benar semua soal aktif." />
        </div>
        <div class="col-md-4">
            <x-kpi-card label="Rata-rata Nilai" metric="average_score" hint="Dari pegawai yang sudah mengisi kuis." />
        </div>
        <div class="col-md-4">
            <x-kpi-card label="Pegawai dalam Cakupan" metric="pegawai_total" hint="Pegawai aktif yang datanya ditampilkan." />
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-lg-6">
            <div class="card card-hover shadow-sm border-0 h-100">
                <div class="card-body">
                    <h2 class="h6 mb-3">Jawaban Benar per Pertanyaan</h2>
                    <div class="table-responsive">
                        <table class="table table-sm align-middle mb-0">
                            <thead>
                                <tr>
                                    <th scope="col">No</th>
                                    <th scope="col">Pertanyaan</th>
                                    <th scope="col" class="text-end">Pegawai Benar</th>
                                </tr>
                            </thead>
                            <tbody id="question-table">
                                <x-table-loading-row colspan="3" />
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <x-chart-card title="Grafik Jawaban Benar" subtitle="Jumlah pegawai yang menjawab benar tiap pertanyaan."
                          canvas-id="question-chart" />
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-5">
            <div class="card card-hover shadow-sm border-0 h-100">
                <div class="card-body">
                    <h2 class="h6 mb-3">Rata-rata Nilai per Departemen</h2>
                    <div class="table-responsive">
                        <table class="table table-sm align-middle mb-0">
                            <thead>
                                <tr>
                                    <th scope="col">Departemen</th>
                                    <th scope="col" class="text-end">Pegawai</th>
                                    <th scope="col" class="text-end">Rata-rata</th>
                                </tr>
                            </thead>
                            <tbody id="departemen-table">
                                <x-table-loading-row colspan="3" />
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-7">
            <x-chart-card title="Pegawai per Keahlian" subtitle="Jumlah pegawai dalam cakupan yang memiliki tiap keahlian."
                          canvas-id="keahlian-chart" />
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset_v('assets/vendor/chartjs/chart.umd.min.js') }}"></script>
    <script src="{{ asset_v('assets/js/dashboard.js') }}"></script>
@endpush
