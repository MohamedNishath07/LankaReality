<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $settings['website_name'] ?? 'LankaRealty' }} - Admin</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        [x-cloak] { display: none !important; }
        .sidebar-open { transform: translateX(0); }
    </style>
</head>
<body class="bg-[#EEF2F6] text-[#182230] antialiased overflow-x-hidden">

    <!-- Mobile overlay -->
    <div x-data="{ sidebarOpen: false }" x-on:click.window="sidebarOpen = false" x-cloak>
        <div x-show="sidebarOpen" x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
             class="fixed inset-0 bg-black/50 z-40 lg:hidden" @click="sidebarOpen = false"></div>
    </div>

    <!-- Sidebar -->
    <aside :class="['fixed inset-y-0 left-0 z-50 w-64 bg-[#142B45] text-white transition-transform duration-300 transform -translate-x-full lg:translate-x-0 lg:shadow-lg border-r border-[#1e3a5f]', 'sidebar-open' ? 'translate-x-0' : '-translate-x-full']" x-data="{ sidebarOpen: false }" x-cloak>
        <div class="flex items-center justify-between h-16 px-6 border-b border-[#1e3a5f]">
            <div class="flex items-center gap-2">
                <div class="h-8 w-8 bg-[#159B78] rounded-lg flex items-center justify-center text-white font-bold text-lg">
                    {{ strtoupper(substr($settings['website_name'] ?? 'LR', 0, 2)) }}
                </div>
                <span class="font-bold text-xl text-white tracking-tight">{{ $settings['website_name'] ?? 'LankaRealty' }}</span>
            </div>
            <button @click="sidebarOpen = false" class="lg:hidden text-white">
                <i-data-lucide="x" class="w-6 h-6"></i-data-lucide>
            </button>
        </div>

        <nav class="mt-6 px-3 space-y-1">
            <div class="px-3 text-xs font-semibold text-[#159B78]/70 uppercase tracking-wider mb-4">Main</div>

            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-4 px-4 py-3 rounded-xl text-[#EEF2F6] hover:bg-[#1e3a5f] hover:text-white transition font-medium {{ request()->routeIs('admin.dashboard') ? 'bg-[#1e3a5f] text-white shadow-sm' : '' }}">
                <i-data-lucide="layout-dashboard" class="w-5 h-5"></i-data-lucide>
                Dashboard
            </a>

            <a href="{{ route('admin.properties.index') }}" class="flex items-center gap-4 px-4 py-3 rounded-xl text-[#EEF2F6] hover:bg-[#1e3a5f] hover:text-white transition font-medium {{ request()->routeIs('admin.properties.*') ? 'bg-[#1e3a5f] text-white shadow-sm' : '' }}">
                <i-data-lucide="building" class="w-5 h-5"></i-data-lucide>
                Properties
            </a>

            <a href="{{ route('admin.property-requests.index') }}" class="flex items-center gap-4 px-4 py-3 rounded-xl text-[#EEF2F6] hover:bg-[#1e3a5f] hover:text-white transition font-medium {{ request()->routeIs('admin.property-requests.*') ? 'bg-[#1e3a5f] text-white shadow-sm' : '' }}">
                <i-data-lucide="file-text" class="w-5 h-5"></i-data-lucide>
                Property Requests
            </a>

            <a href="{{ route('admin.properties.create') }}" class="flex items-center gap-4 px-4 py-3 rounded-xl text-[#EEF2F6] hover:bg-[#1e3a5f] hover:text-white transition font-medium">
                <i-data-lucide="plus" class="w-5 h-5"></i-data-lucide>
                Add Property
            </a>

            <a href="{{ route('admin.advertisements.index') }}" class="flex items-center gap-4 px-4 py-3 rounded-xl text-[#EEF2F6] hover:bg-[#1e3a5f] hover:text-white transition font-medium {{ request()->routeIs('admin.advertisements.*') ? 'bg-[#1e3a5f] text-white shadow-sm' : '' }}">
                <i-data-lucide="image" class="w-5 h-5"></i-data-lucide>
                Advertisements
            </a>

            <a href="{{ route('admin.homepage.index') }}" class="flex items-center gap-4 px-4 py-3 rounded-xl text-[#EEF2F6] hover:bg-[#1e3a5f] hover:text-white transition font-medium {{ request()->routeIs('admin.homepage.*') ? 'bg-[#1e3a5f] text-white shadow-sm' : '' }}">
                <i-data-lucide="grid" class="w-5 h-5"></i-data-lucide>
                Homepage Management
            </a>

            <a href="{{ route('admin.settings.index') }}" class="flex items-center gap-4 px-4 py-3 rounded-xl text-[#EEF2F6] hover:bg-[#1e3a5f] hover:text-white transition font-medium {{ request()->routeIs('admin.settings.*') ? 'bg-[#1e3a5f] text-white shadow-sm' : '' }}">
                <i-data-lucide="settings" class="w-5 h-5"></i-data-lucide>
                Website Settings
            </a>

            <a href="{{ route('admin.inquiries.index') }}" class="flex items-center gap-4 px-4 py-3 rounded-xl text-[#EEF2F6] hover:bg-[#1e3a5f] hover:text-white transition font-medium {{ request()->routeIs('admin.inquiries.*') ? 'bg-[#1e3a5f] text-white shadow-sm' : '' }}">
                <i-data-lucide="message-circle" class="w-5 h-5"></i-data-lucide>
                Customer Messages
            </a>

            <a href="{{ route('admin.locations.index') }}" class="flex items-center gap-4 px-4 py-3 rounded-xl text-[#EEF2F6] hover:bg-[#1e3a5f] hover:text-white transition font-medium {{ request()->routeIs('admin.locations.*') ? 'bg-[#1e3a5f] text-white shadow-sm' : '' }}">
                <i-data-lucide="map-pin" class="w-5 h-5"></i-data-lucide>
                Location Management
            </a>

            <a href="{{ route('admin.profile') }}" class="flex items-center gap-4 px-4 py-3 rounded-xl text-[#EEF2F6] hover:bg-[#1e3a5f] hover:text-white transition font-medium {{ request()->routeIs('admin.profile') ? 'bg-[#1e3a5f] text-white shadow-sm' : '' }}">
                <i-data-lucide="user" class="w-5 h-5"></i-data-lucide>
                Admin Profile
            </a>

            <div class="px-3 text-xs font-semibold text-[#159B78]/70 uppercase tracking-wider mt-6 mb-4">Account</div>

            <form method="POST" action="{{ route('admin.logout') }}" class="flex items-center gap-4 px-4 py-3 rounded-xl text-[#EEF2F6] hover:bg-[#1e3a5f] hover:text-white transition font-medium">
                @csrf
                <i-data-lucide="log-out" class="w-5 h-5"></i-data-lucide>
                <span>Logout</span>
            </form>
        </nav>
    </aside>

    <!-- Mobile menu button -->
    <div class="lg:hidden fixed top-0 left-0 z-60 p-4">
        <button @click="sidebarOpen = true" class="bg-[#142B45] text-white p-2 rounded-lg shadow-lg">
            <i-data-lucide="menu" class="w-6 h-6"></i-data-lucide>
        </button>
    </div>

    <!-- Main Content -->
    <main class="lg:pl-64 p-4 lg:p-6 min-h-screen">
        @include('admin.partials.flash')

        <div class="max-w-7xl mx-auto">
            @yield('content')
        </div>
    </main>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>
