<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $siteSettings['website_name'] ?? 'LankaRealty' }} - Admin</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="admin-site min-h-screen bg-[#EEF2F6] text-[#182230] antialiased @unless (request()->routeIs('admin.login')) lg:grid lg:grid-cols-[17rem_minmax(0,1fr)] @endunless">

@unless (request()->routeIs('admin.login'))
    <!-- Sidebar -->
    <aside class="flex w-full flex-col bg-[#142B45] text-white lg:sticky lg:top-0 lg:h-screen lg:min-h-screen">
        <div class="flex h-16 flex-shrink-0 items-center justify-between gap-3 border-b border-[#1e3a5f] px-5">
            <div class="flex min-w-0 items-center gap-3">
                <div class="flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-lg bg-[#159B78] text-sm font-bold text-white">
                    {{ strtoupper(substr($siteSettings['website_name'] ?? 'LR', 0, 2)) }}
                </div>
                <span class="truncate text-lg font-bold tracking-tight text-white">{{ $siteSettings['website_name'] ?? 'LankaRealty' }}</span>
            </div>
            <button type="button" id="admin-menu-toggle" aria-controls="admin-sidebar-nav" aria-expanded="false" aria-label="Open navigation menu"
                class="flex h-11 w-11 flex-shrink-0 items-center justify-center rounded-lg text-white transition hover:bg-[#1e3a5f] focus:outline-none focus:ring-2 focus:ring-[#159B78] lg:hidden">
                <svg width="24" height="24" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path id="admin-menu-open-icon" d="M3 6h18M3 12h18M3 18h18"/>
                    <path id="admin-menu-close-icon" class="hidden" d="M5 5l14 14M5 19L19 5"/>
                </svg>
            </button>
        </div>

        <nav id="admin-sidebar-nav" class="admin-sidebar-nav hidden flex-col space-y-1 overflow-y-auto px-3 py-4 lg:flex lg:flex-1">
            <div class="px-3 text-xs font-semibold text-[#159B78]/70 uppercase tracking-wider mb-3">Main</div>

            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-[#EEF2F6] hover:bg-[#1e3a5f] hover:text-white transition font-medium {{ request()->routeIs('admin.dashboard') ? 'bg-[#1e3a5f] text-white' : '' }}">
                <i data-lucide="layout-dashboard" class="w-5 h-5 flex-shrink-0"></i>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('admin.properties.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-[#EEF2F6] hover:bg-[#1e3a5f] hover:text-white transition font-medium {{ request()->routeIs('admin.properties.*') ? 'bg-[#1e3a5f] text-white' : '' }}">
                <i data-lucide="building" class="w-5 h-5 flex-shrink-0"></i>
                <span>Properties</span>
            </a>

            <a href="{{ route('admin.property-requests.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-[#EEF2F6] hover:bg-[#1e3a5f] hover:text-white transition font-medium {{ request()->routeIs('admin.property-requests.*') ? 'bg-[#1e3a5f] text-white' : '' }}">
                <i data-lucide="file-text" class="w-5 h-5 flex-shrink-0"></i>
                <span>Property Requests</span>
            </a>
            </a>

            <a href="{{ route('admin.homepage.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-[#EEF2F6] hover:bg-[#1e3a5f] hover:text-white transition font-medium {{ request()->routeIs('admin.homepage.*') ? 'bg-[#1e3a5f] text-white' : '' }}">
                <i data-lucide="grid" class="w-5 h-5 flex-shrink-0"></i>
                <span>Homepage Management</span>
            </a>

            <a href="{{ route('admin.pages.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-[#EEF2F6] hover:bg-[#1e3a5f] hover:text-white transition font-medium {{ request()->routeIs('admin.pages.*') ? 'bg-[#1e3a5f] text-white' : '' }}">
                <i data-lucide="file-text" class="w-5 h-5 flex-shrink-0"></i>
                <span>Page Management</span>
            </a>
            <a href="{{ route('admin.settings.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-[#EEF2F6] hover:bg-[#1e3a5f] hover:text-white transition font-medium {{ request()->routeIs('admin.settings.*') ? 'bg-[#1e3a5f] text-white' : '' }}">
                <i data-lucide="settings" class="w-5 h-5 flex-shrink-0"></i>
                <span>Website Settings</span>
            </a>

            <a href="{{ route('admin.inquiries.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-[#EEF2F6] hover:bg-[#1e3a5f] hover:text-white transition font-medium {{ request()->routeIs('admin.inquiries.*') ? 'bg-[#1e3a5f] text-white' : '' }}">
                <i data-lucide="message-circle" class="w-5 h-5 flex-shrink-0"></i>
                <span>Customer Messages</span>
            </a>

            <a href="{{ route('admin.locations.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-[#EEF2F6] hover:bg-[#1e3a5f] hover:text-white transition font-medium {{ request()->routeIs('admin.locations.*') ? 'bg-[#1e3a5f] text-white' : '' }}">
                <i data-lucide="map-pin" class="w-5 h-5 flex-shrink-0"></i>
                <span>Location Management</span>
            </a>

            <a href="{{ route('admin.profile') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-[#EEF2F6] hover:bg-[#1e3a5f] hover:text-white transition font-medium {{ request()->routeIs('admin.profile') ? 'bg-[#1e3a5f] text-white' : '' }}">
                <i data-lucide="user" class="w-5 h-5 flex-shrink-0"></i>
                <span>Admin Profile</span>
            </a>

            <div class="px-3 text-xs font-semibold text-[#159B78]/70 uppercase tracking-wider mt-6 mb-3">Account</div>

            <form method="POST" action="{{ route('admin.logout') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-[#EEF2F6] hover:bg-[#1e3a5f] hover:text-white transition font-medium">
                @csrf
                <i data-lucide="log-out" class="w-5 h-5 flex-shrink-0"></i>
                <span>Logout</span>
            </form>
        </nav>
    </aside>
@endunless
    <main class="min-w-0 w-full min-h-screen p-4 sm:p-6 lg:p-8">
        @include('admin.partials.flash')

        <div class="max-w-full w-full">
            @yield('content')
        </div>
    </main>

@unless (request()->routeIs('admin.login'))
    <script>

        const adminMenuToggle = document.getElementById('admin-menu-toggle');
        const adminSidebarNav = document.getElementById('admin-sidebar-nav');
        const adminMenuOpenIcon = document.getElementById('admin-menu-open-icon');
        const adminMenuCloseIcon = document.getElementById('admin-menu-close-icon');

        const setMobileMenuOpen = (isOpen) => {
            adminMenuToggle.setAttribute('aria-expanded', String(isOpen));
            adminMenuToggle.setAttribute('aria-label', isOpen ? 'Close navigation menu' : 'Open navigation menu');
            adminSidebarNav.classList.toggle('hidden', !isOpen);
            adminMenuOpenIcon.classList.toggle('hidden', isOpen);
            adminMenuCloseIcon.classList.toggle('hidden', !isOpen);
        };

        adminMenuToggle.addEventListener('click', () => {
            setMobileMenuOpen(adminMenuToggle.getAttribute('aria-expanded') !== 'true');
        });

        window.matchMedia('(min-width: 64rem)').addEventListener('change', (event) => {
            if (event.matches) {
                setMobileMenuOpen(false);
            }
        });
    </script>
@endunless
</body>
</html>
