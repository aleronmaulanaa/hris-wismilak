@props(['route', 'label'])

{{-- Link hanya dirender jika route-nya sudah terdaftar, sehingga navbar tidak error selama fitur dibangun bertahap. --}}
@if (Route::has($route))
    <li class="nav-item">
        <a @class(['nav-link', 'active' => request()->routeIs($route)])
           href="{{ route($route) }}"
           @if (request()->routeIs($route)) aria-current="page" @endif>{{ $label }}</a>
    </li>
@endif
