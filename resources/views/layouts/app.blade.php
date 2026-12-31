<!DOCTYPE html>
<html lang="en">
@php
    $settings = $settings ?? $siteSettings ?? [];
    $primaryColor = $settings['primary_color'] ?? '#142B45';
    $secondaryColor = $settings['secondary_color'] ?? '#159B78';
    $primaryColor = preg_match('/\A#[0-9A-Fa-f]{6}\z/', $primaryColor) ? $primaryColor : '#142B45';
    $secondaryColor = preg_match('/\A#[0-9A-Fa-f]{6}\z/', $secondaryColor) ? $secondaryColor : '#159B78';
@endphp
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @if(!empty($settings['favicon']))
        <link rel="icon" href="{{ asset('storage/'.$settings['favicon']) }}">
    @endif
    <title>{{ $settings['website_name'] ?? 'LankaRealty' }} @yield('title')</title>
    <meta name="description" content="@yield('description')">
    <meta property="og:title" content="@yield('og_title', $settings['website_name'] ?? 'LankaRealty')">
    <meta property="og:description" content="@yield('og_description')">
    <meta property="og:type" content="website">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        [x-cloak] { display: none !important; }
        .public-site { background-image: url('{{ asset(\App\Support\SiteBackground::forPrimaryColor($primaryColor)) }}'); }
    </style>
</head>
<body style="--site-primary: {{ $primaryColor }}; --site-secondary: {{ $secondaryColor }}" class="public-site bg-[#F8FAFC] text-[#182230] antialiased">

    @include('layouts.partials.navbar')

    <main>
        @yield('content')
    </main>

    @include('layouts.partials.footer')

    <script>
        window.settings = @js($settings);
    </script>
</body>
</html>
