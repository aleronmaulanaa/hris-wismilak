@extends('layouts.app')

@section('title', 'Akses Ditolak')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card shadow-sm border-0 text-center">
                <div class="card-body p-5">
                    <p class="display-4 fw-bold text-brand mb-2">403</p>
                    <h1 class="h4 mb-2">Akses Ditolak</h1>
                    <p class="text-body-secondary mb-4">
                        {{ $exception->getMessage() ?: 'Anda tidak memiliki izin untuk membuka halaman ini.' }}
                    </p>
                    <a href="{{ route('pegawai.index') }}" class="btn btn-brand">Kembali ke Daftar Pegawai</a>
                </div>
            </div>
        </div>
    </div>
@endsection
