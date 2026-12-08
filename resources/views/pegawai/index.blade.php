@extends('layouts.app')

@section('title', 'Daftar Pegawai')

@push('styles')
    <link rel="stylesheet" href="{{ asset_v('assets/vendor/datatables/dataTables.bootstrap5.min.css') }}">
@endpush

@section('content')
    {{-- URL endpoint dikirim ke pegawai.js lewat data-*; __ID__ diganti id pegawai di JS. --}}
    <div class="card shadow-sm border-0" id="pegawai-page"
         data-data-url="{{ route('pegawai.data') }}"
         data-store-url="{{ route('pegawai.store') }}"
         data-show-url="{{ route('pegawai.show', ['pegawai' => '__ID__']) }}"
         data-update-url="{{ route('pegawai.update', ['pegawai' => '__ID__']) }}"
         data-destroy-url="{{ route('pegawai.destroy', ['pegawai' => '__ID__']) }}"
         data-can-manage="{{ auth()->check() ? 'true' : 'false' }}">
        <div class="card-body">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 page-title-actions">
                <div>
                    <h1 class="h4 mb-1">Daftar Pegawai</h1>
                    <p class="text-body-secondary mb-0">Pegawai aktif beserta jabatan, departemen, dan keahliannya.</p>
                </div>
                @auth
                    <button type="button" class="btn btn-brand" id="btn-add-pegawai">+ Tambah Pegawai</button>
                @endauth
            </div>

            <div class="row g-2 mb-3">
                <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                    <label for="filter-departemen" class="form-label small text-body-secondary mb-1">Departemen</label>
                    <select class="form-select form-select-sm" id="filter-departemen">
                        <option value="">Semua departemen</option>
                        @foreach ($departemenList as $departemen)
                            <option value="{{ $departemen->id }}">{{ $departemen->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                    <label for="filter-gender" class="form-label small text-body-secondary mb-1">Gender</label>
                    <select class="form-select form-select-sm" id="filter-gender">
                        <option value="">Semua gender</option>
                        @foreach ($genderLabels as $code => $label)
                            <option value="{{ $code }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle w-100" id="pegawai-table">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Gender</th>
                            <th>Jabatan</th>
                            <th>Departemen</th>
                            <th class="col-optional">Alamat</th>
                            <th>Keahlian</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>

    @auth
        <x-pegawai-form-modal :departemen-list="$departemenList" :keahlian-list="$keahlianList" :gender-labels="$genderLabels" />

        <x-confirm-modal id="delete-pegawai-modal" title="Hapus Pegawai" confirm-label="Ya, hapus">
            Hapus pegawai <strong data-confirm-name></strong>? Data tidak dihapus permanen, hanya dinonaktifkan.
        </x-confirm-modal>
    @endauth
@endsection

@push('scripts')
    <script src="{{ asset_v('assets/vendor/datatables/dataTables.min.js') }}"></script>
    <script src="{{ asset_v('assets/vendor/datatables/dataTables.bootstrap5.min.js') }}"></script>
    <script src="{{ asset_v('assets/js/pegawai.js') }}"></script>
@endpush
