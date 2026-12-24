@props([
    'title' => null,
    'description' => null,
    'page' => null,
    'active' => null,
])

@php
    $pageTitle = $title ? $title.' | '.config('zarin.name') : config('zarin.name').' | '.config('zarin.tagline');
    $metaDescription = $description ?: config('zarin.description');
@endphp

<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $metaDescription }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta name="theme-color" content="#FFFFFF">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ config('zarin.name') }}">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset('images/og-image.jpg') }}">
    <meta name="twitter:card" content="summary_large_image">

    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">

    <script>
        // Apply a returning visitor's theme before the page paints. New visitors start in light mode.
        try { if (localStorage.getItem('zarin-theme') === 'dark') document.documentElement.dataset.theme = 'dark'; } catch (_) {}
    </script>

    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{ $head ?? '' }}
</head>
<body @class(["page-{$page}" => $page])>
    <a class="skip-link" href="#main">Skip to content</a>
    <x-site.header :active="$active ?? $page" />
    <main id="main">
        {{ $slot }}
    </main>
    <x-site.footer />
</body>
</html>
