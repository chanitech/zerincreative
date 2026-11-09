@props([
    'title' => null,
    'description' => null,
    'image' => null,
    'type' => 'website',
])

@php
    $siteName = config('zarin.name');
    $pageTitle = $title ? $title.' | '.$siteName : $siteName.' | '.config('zarin.tagline');
    $metaDescription = $description ?: config('zarin.description');
    $canonical = url()->current();
    $ogImage = $image ?: asset('images/og-image.jpg');
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script>
        // Enables scroll-reveal styles; falls back to plain content if scripts fail to load.
        document.documentElement.classList.add('js');
        setTimeout(function () { if (!window.__zarinReady) document.documentElement.classList.remove('js'); }, 3000);
    </script>

    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $metaDescription }}">
    <link rel="canonical" href="{{ $canonical }}">
    <meta name="theme-color" content="#061b34">

    <meta property="og:type" content="{{ $type }}">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:url" content="{{ $canonical }}">
    <meta property="og:image" content="{{ $ogImage }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $pageTitle }}">
    <meta name="twitter:description" content="{{ $metaDescription }}">
    <meta name="twitter:image" content="{{ $ogImage }}">

    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="32x32">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">

    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{ $head ?? '' }}
</head>
<body class="min-h-screen bg-white">
    <a href="#main" class="sr-only z-[100] rounded-full bg-brand-blue px-5 py-3 font-display text-sm font-semibold text-white focus:not-sr-only focus:fixed focus:top-4 focus:left-4">
        Skip to content
    </a>

    <x-site.header />

    <main id="main">
        {{ $slot }}
    </main>

    <x-site.footer />
    <x-site.lightbox />
</body>
</html>
