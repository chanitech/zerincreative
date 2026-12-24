@props(['active' => null])

@php
    $links = ['home' => 'Home', 'services' => 'Services', 'work' => 'Our Work', 'products' => 'Products', 'about' => 'About Us'];
@endphp

<header class="site-header">
    <div class="container nav-wrap">
        <a class="brand" href="{{ route('home') }}">
            <img class="logo-on-light" src="{{ asset('assets/brand/logos/zarin-logo-dark.webp') }}" alt="{{ config('zarin.name') }}" width="800" height="233">
            <img class="logo-on-dark" src="{{ asset('assets/brand/logos/zarin-logo-white.webp') }}" alt="{{ config('zarin.name') }}" width="800" height="232">
        </a>
        <div class="nav-actions">
            <nav class="main-nav" id="main-nav" aria-label="Main">
                @foreach ($links as $name => $label)
                    <a href="{{ route($name) }}" @if ($active === $name) class="active" aria-current="page" @endif>{{ $label }}</a>
                @endforeach
                <a href="{{ route('contact') }}" @class(['nav-cta', 'active' => $active === 'contact']) @if ($active === 'contact') aria-current="page" @endif>Start a Project <span aria-hidden="true">↗</span></a>
            </nav>
            <button class="theme-toggle" type="button" aria-label="Switch to dark mode" title="Switch to dark mode"><span class="theme-icon" aria-hidden="true">☾</span></button>
            <button class="menu-toggle" type="button" aria-label="Open navigation" aria-expanded="false" aria-controls="main-nav">☰</button>
        </div>
    </div>
</header>
