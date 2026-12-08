@props(['route', 'label'])

<li class="nav-item">
    <a @class(['nav-link', 'active' => request()->routeIs($route)])
       href="{{ route($route) }}"
       @if (request()->routeIs($route)) aria-current="page" @endif>{{ $label }}</a>
</li>
