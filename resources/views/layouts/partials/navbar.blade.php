<nav class="bg-white border-b border-[#EEF2F6] sticky top-0 z-50 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between min-h-16 gap-4 items-center">
            <div class="flex items-center gap-2">
                @if (!empty($settings['logo']))
                    <img src="{{ asset('storage/' . $settings['logo']) }}" alt="Logo" class="h-10 w-auto max-w-20 sm:max-w-32 object-contain">
                @else
                    <div class="h-10 w-10 bg-primary rounded-lg flex items-center justify-center text-white font-bold text-lg">
                        {{ strtoupper(substr($settings['website_name'] ?? 'LR', 0, 2)) }}
                    </div>
                @endif
                <span class="font-bold text-lg sm:text-xl text-primary tracking-tight">
                    {{ $settings['website_name'] ?? 'LankaRealty' }}
                </span>
            </div>

            <div class="hidden lg:flex flex-wrap justify-end items-center gap-4 py-2">
                @for($slot = 1; $slot <= 5; $slot++)
                    @if($settings["navigation_{$slot}_label"])
                        <a href="{{ $settings["navigation_{$slot}_url"] }}" class="{{ $slot === 5 ? 'bg-primary text-white px-5 py-2 rounded-lg font-medium hover:bg-primary-dark transition' : 'text-[#182230] font-medium hover:text-secondary transition' }}">{{ $settings["navigation_{$slot}_label"] }}</a>
                    @endif
                @endfor
            </div>

            <div class="lg:hidden flex items-center gap-2">
                <button id="mobile-menu-btn" aria-expanded="false" aria-controls="mobile-menu" class="min-h-11 px-2 text-[#182230]">
                    <span>Menu</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile menu -->
    <div id="mobile-menu" class="hidden lg:hidden bg-white border-t border-[#EEF2F6] p-4 space-y-2">
        @for($slot = 1; $slot <= 5; $slot++)
            @if($settings["navigation_{$slot}_label"])
                <a href="{{ $settings["navigation_{$slot}_url"] }}" class="{{ $slot === 5 ? 'block px-4 py-2 bg-primary text-white text-center rounded font-medium' : 'block px-4 py-2 text-[#182230] hover:bg-[#EEF2F6] rounded' }}">{{ $settings["navigation_{$slot}_label"] }}</a>
            @endif
        @endfor
    </div>
</nav>

<script>
    document.getElementById('mobile-menu-btn')?.addEventListener('click', function () {
        const hidden = document.getElementById('mobile-menu').classList.toggle('hidden');
        this.setAttribute('aria-expanded', String(!hidden));
    });
</script>
