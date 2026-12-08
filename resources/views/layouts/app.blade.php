<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') | HRIS Wismilak</title>

    <link rel="stylesheet" href="{{ asset_v('assets/vendor/bootstrap/bootstrap.min.css') }}">
    @stack('styles')
    <link rel="stylesheet" href="{{ asset_v('assets/css/app.css') }}">
</head>
<body class="bg-body-tertiary">
    <nav class="navbar navbar-expand-lg navbar-dark bg-brand shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-semibold" href="{{ route('pegawai.index') }}">HRIS Wismilak</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#main-navbar"
                    aria-controls="main-navbar" aria-expanded="false" aria-label="Tampilkan menu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="main-navbar">
                <ul class="navbar-nav me-auto">
                    <x-nav-link route="pegawai.index" label="Pegawai" />
                    <x-nav-link route="statistik.index" label="Statistik" />
                    @auth
                        @if ($isManager)
                            <x-nav-link route="struktur-organisasi.index" label="Struktur Organisasi" />
                        @endif
                        <x-nav-link route="dashboard.index" label="Dashboard" />
                    @endauth
                </ul>

                <ul class="navbar-nav align-items-lg-center">
                    @auth
                        <li class="nav-item">
                            <span class="navbar-text me-lg-3">{{ auth()->user()->username }}</span>
                        </li>
                        @if (Route::has('logout'))
                            <li class="nav-item">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-light">Logout</button>
                                </form>
                            </li>
                        @endif
                    @else
                        <x-nav-link route="login" label="Login" />
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <main class="container py-4">
        @yield('content')
    </main>

    @include('partials.toast')

    <script src="{{ asset_v('assets/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset_v('assets/vendor/bootstrap/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset_v('assets/js/app.js') }}"></script>
    @stack('scripts')
</body>
</html>
