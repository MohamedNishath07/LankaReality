<nav class="bg-white border-b border-[#EEF2F6] sticky top-0 z-50 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">
            <div class="flex items-center gap-2">
                @if (!empty($settings['logo']))
                    <img src="{{ asset('storage/' . $settings['logo']) }}" alt="Logo" class="h-10 w-auto">
                @else
                    <div class="h-10 w-10 bg-[#142B45] rounded-lg flex items-center justify-center text-white font-bold text-lg">
                        {{ strtoupper(substr($settings['website_name'] ?? 'LR', 0, 2)) }}
                    </div>
                @endif
                <span class="font-bold text-xl text-[#142B45] tracking-tight">
                    {{ $settings['website_name'] ?? 'LankaRealty' }}
                </span>
            </div>

            <div class="hidden md:flex items-center gap-8">
                <a href="{{ route('home') }}" class="text-[#182230] font-medium hover:text-[#159B78] transition">Home</a>
                <a href="{{ route('properties.index') }}" class="text-[#182230] font-medium hover:text-[#159B78] transition">Properties</a>
                <a href="{{ route('pages.about') }}" class="text-[#182230] font-medium hover:text-[#159B78] transition">About</a>
                <a href="{{ route('pages.contact') }}" class="text-[#182230] font-medium hover:text-[#159B78] transition">Contact</a>
                <a href="{{ route('property-requests.create') }}" class="bg-[#142B45] text-white px-5 py-2 rounded-lg font-medium hover:bg-[#0e2034] transition">Add Property</a>
            </div>

            <div class="md:hidden flex items-center gap-2">
                <button id="mobile-menu-btn" class="text-[#182230]">
                    <i-data-lucide="menu" class="w-6 h-6"></i-data-lucide>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile menu -->
    <div id="mobile-menu" class="hidden md:hidden bg-white border-t border-[#EEF2F6] p-4 space-y-2">
        <a href="{{ route('home') }}" class="block px-4 py-2 text-[#182230] hover:bg-[#EEF2F6] rounded">Home</a>
        <a href="{{ route('properties.index') }}" class="block px-4 py-2 text-[#182230] hover:bg-[#EEF2F6] rounded">Properties</a>
        <a href="{{ route('pages.about') }}" class="block px-4 py-2 text-[#182230] hover:bg-[#EEF2F6] rounded">About</a>
        <a href="{{ route('pages.contact') }}" class="block px-4 py-2 text-[#182230] hover:bg-[#EEF2F6] rounded">Contact</a>
        <a href="{{ route('property-requests.create') }}" class="block px-4 py-2 bg-[#142B45] text-white text-center rounded font-medium">Add Property</a>
    </div>
</nav>

<script>
    document.getElementById('mobile-menu-btn')?.addEventListener('click', function () {
        document.getElementById('mobile-menu').classList.toggle('hidden');
    });
</script>
