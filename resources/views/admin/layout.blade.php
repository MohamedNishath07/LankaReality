<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>@yield('title', 'Dashboard') | {{ $siteSettings['website_name'] ?? 'LankaRealty' }} Admin</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#132B40">
    @if(!empty($siteSettings['favicon']))
        <link rel="icon" href="{{ asset('storage/'.$siteSettings['favicon']) }}">
    @endif
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/admin-marketplace.css') }}?v={{ filemtime(public_path('css/admin-marketplace.css')) }}">
    <script defer src="{{ asset('js/admin-marketplace.js') }}?v={{ filemtime(public_path('js/admin-marketplace.js')) }}"></script>
</head>
<body class="admin-site antialiased {{ request()->routeIs('admin.login') ? 'ad-login' : 'ad-workspace' }}" data-screen="{{ request()->route()->getName() }}">
@unless(request()->routeIs('admin.login'))
    <a class="ad-skip" href="#admin-main">Skip to content</a>
    <aside class="ad-sidebar">
        <div class="ad-mast">
            <a href="{{ route('admin.dashboard') }}">@include('admin.partials.brand')</a>
            <button type="button" id="admin-menu-toggle" aria-controls="admin-sidebar-nav" aria-expanded="false" aria-label="Open navigation menu">
                <x-marketplace-icon name="menu"/>
                @include('admin.partials.icon', ['symbol' => 'close'])
            </button>
        </div>
        <nav id="admin-sidebar-nav" class="admin-sidebar-nav" aria-label="Administration">
            @foreach([
                'Workspace' => [
                    ['admin.dashboard', 'admin.dashboard', 'grid', 'Dashboard'],
                    ['admin.properties.index', 'admin.properties.*', 'apartment', 'Properties'],
                    ['admin.property-requests.index', 'admin.property-requests.*', 'file-text', 'Property Requests'],
                    ['admin.inquiries.index', 'admin.inquiries.*', 'mail', 'Customer Messages'],
                ],
                'Website' => [
                    ['admin.homepage.index', 'admin.homepage.*', 'home', 'Homepage Management'],
                    ['admin.pages.index', 'admin.pages.*', 'other', 'Page Management'],
                    ['admin.locations.index', 'admin.locations.*', 'map-pin', 'Location Management'],
                    ['admin.settings.index', 'admin.settings.*', 'settings', 'Website Settings'],
                ],
                'Account' => [
                    ['admin.profile', 'admin.profile', 'user', 'Admin Profile'],
                    ['home', 'home', 'external', 'View website'],
                ],
            ] as $group => $links)
                <p>{{ $group }}</p>
                @foreach($links as [$destination, $match, $icon, $label])
                    <a href="{{ route($destination) }}" @if(request()->routeIs($match)) aria-current="page" @endif>
                        @include('admin.partials.icon', ['symbol' => $icon])
                        {{ $label }}
                    </a>
                @endforeach
            @endforeach
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit">@include('admin.partials.icon', ['symbol' => 'logout']) Logout</button>
            </form>
        </nav>
    </aside>
    <nav class="ad-dock" aria-label="Admin shortcuts">
        @foreach([
            ['admin.dashboard','admin.dashboard','grid','Dashboard'],
            ['admin.properties.index','admin.properties.*','apartment','Listings'],
            ['admin.properties.create','admin.properties.create','plus','Add'],
            ['admin.property-requests.index','admin.property-requests.*','file-text','Requests'],
            ['admin.inquiries.index','admin.inquiries.*','mail','Inbox'],
        ] as [$destination, $match, $icon, $label])
            <a href="{{ route($destination) }}"
                @if(request()->routeIs($match) && !($label === 'Listings' && request()->routeIs('admin.properties.create'))) aria-current="page" @endif>
                @include('admin.partials.icon', ['symbol' => $icon])
                <span>{{ $label }}</span>
            </a>
        @endforeach
    </nav>
@endunless
<main id="admin-main">
    @include('admin.partials.flash')
    @yield('content')
</main>
</body>
</html>
