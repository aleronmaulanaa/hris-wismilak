@extends('layouts.app')

@section('title', 'Login')

@section('content')
    <div class="row justify-content-center">
        <div class="col-sm-9 col-md-6 col-lg-4">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h1 class="h4 mb-1">Login</h1>
                    <p class="text-body-secondary small mb-4">Masuk menggunakan akun HRIS Anda.</p>

                    <form method="POST" action="{{ route('login.attempt') }}" novalidate data-loading-form>
                        @csrf
                        <div class="mb-3">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" id="username" name="username" value="{{ old('username') }}"
                                   @class(['form-control', 'is-invalid' => $errors->has('username')])
                                   autocomplete="username" required autofocus>
                            @error('username')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-4">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" id="password" name="password"
                                   @class(['form-control', 'is-invalid' => $errors->has('password')])
                                   autocomplete="current-password" required>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-brand w-100" data-loading-label="Memproses...">Masuk</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
