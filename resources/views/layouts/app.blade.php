<!DOCTYPE html>
<html lang="en">
@php
    $settings = $settings ?? $siteSettings ?? [];
    $primaryColor = $settings['primary_color'] ?? '#132B40';
    $secondaryColor = $settings['secondary_color'] ?? '#0F766E';
    $primaryColor = preg_match('/\A#[0-9A-Fa-f]{6}\z/', $primaryColor) ? $primaryColor : '#142B45';
    $secondaryColor = preg_match('/\A#[0-9A-Fa-f]{6}\z/', $secondaryColor) ? $secondaryColor : '#159B78';
@endphp
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    @if(!empty($settings['favicon']))
        <link rel="icon" href="{{ asset('storage/'.$settings['favicon']) }}">
    @endif
    <title>{{ $settings['website_name'] ?? 'LankaRealty' }} @yield('title')</title>
    <meta name="description" content="@yield('description')">
    <meta property="og:title" content="@yield('og_title', $settings['website_name'] ?? 'LankaRealty')">
    <meta property="og:description" content="@yield('og_description')">
    <meta property="og:type" content="website">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/marketplace.css') }}?v={{ filemtime(public_path('css/marketplace.css')) }}">
    <script defer src="{{ asset('js/marketplace.js') }}?v={{ filemtime(public_path('js/marketplace.js')) }}"></script>
    <style>
        [x-cloak] { display: none !important; }
        .public-site { background-image: url('{{ asset(\App\Support\SiteBackground::forPrimaryColor($primaryColor)) }}'); }
    </style>
    <meta name="theme-color" content="#132B40">
</head>
<body data-primary="{{ strtolower($primaryColor) }}" data-accent="{{ strtolower($secondaryColor) }}" style="--site-primary: {{ $primaryColor }}; --site-secondary: {{ $secondaryColor }}" class="public-site bg-[#F8FAFC] text-[#182230] antialiased">

    <a class="mk-skip" href="#main-content">Skip to content</a>
    @include('layouts.partials.navbar')

    <main id="main-content">
        @yield('content')
    </main>

    @include('layouts.partials.footer')
    @include('layouts.partials.bottom-nav')

    <script>
        window.settings = @js($settings);
    </script>
</body>
</html>
