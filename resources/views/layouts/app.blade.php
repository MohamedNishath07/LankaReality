<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $settings['website_name'] ?? 'LankaRealty' }} @yield('title')</title>
    <meta name="description" content="@yield('description')">
    <meta property="og:title" content="@yield('og_title', $settings['website_name'] ?? 'LankaRealty')">
    <meta property="og:description" content="@yield('og_description')">
    <meta property="og:type" content="website">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-[#F8FAFC] text-[#182230] antialiased">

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
