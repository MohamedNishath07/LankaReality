<footer class="bg-[#142B45] text-white mt-auto">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-12">
            <div class="col-span-1 md:col-span-1">
                @if (!empty($settings['logo']))
                    <img src="{{ asset('storage/' . $settings['logo']) }}" alt="Logo" class="h-10 w-auto mb-4">
                @else
                    <div class="h-10 w-10 bg-[#159B78] rounded-lg flex items-center justify-center text-white font-bold text-lg mb-4">
                        {{ strtoupper(substr($settings['website_name'] ?? 'LR', 0, 2)) }}
                    </div>
                @endif
                <p class="text-[#EEF2F6] text-sm leading-relaxed max-w-xs">
                    {{ $settings['footer_description'] ?? 'Your trusted partner for real estate in Sri Lanka.' }}
                </p>
            </div>

            <div>
                <h4 class="text-white font-semibold mb-6">Contact</h4>
                <p class="text-[#EEF2F6] text-sm mb-2"><i-data-lucide="phone" class="w-4 h-4 inline mr-2"></i-data-lucide>{{ $settings['contact_phone'] ?? '+94770000000' }}</p>
                <p class="text-[#EEF2F6] text-sm mb-2"><i-data-lucide="mail" class="w-4 h-4 inline mr-2"></i-data-lucide>{{ $settings['contact_email'] ?? 'info@LankaRealty.com' }}</p>
                <p class="text-[#EEF2F6] text-sm"><i-data-lucide="map-pin" class="w-4 h-4 inline mr-2"></i-data-lucide>{{ $settings['address'] ?? 'Colombo, Sri Lanka' }}</p>
            </div>

            <div>
                <h4 class="text-white font-semibold mb-6">Quick Links</h4>
                <ul class="space-y-3 text-sm">
                    <li><a href="{{ route('home') }}" class="text-[#159B78] hover:text-white transition">Home</a></li>
                    <li><a href="{{ route('properties.index') }}" class="text-[#159B78] hover:text-white transition">Properties</a></li>
                    <li><a href="{{ route('pages.about') }}" class="text-[#159B78] hover:text-white transition">About</a></li>
                    <li><a href="{{ route('pages.contact') }}" class="text-[#159B78] hover:text-white transition">Contact</a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-white font-semibold mb-6">Follow Us</h4>
                <div class="flex gap-4">
                    <a href="{{ $settings['facebook_link'] ?? '#' }}" class="text-[#EEF2F6] hover:text-white transition"><i-data-lucide="facebook" class="w-5 h-5"></i-data-lucide></a>
                    <a href="{{ $settings['twitter_link'] ?? '#' }}" class="text-[#EEF2F6] hover:text-white transition"><i-data-lucide="x" class="w-5 h-5"></i-data-lucide></a>
                    <a href="{{ $settings['instagram_link'] ?? '#' }}" class="text-[#EEF2F6] hover:text-white transition"><i-data-lucide="instagram" class="w-5 h-5"></i-data-lucide></a>
                    <a href="{{ $settings['linkedin_link'] ?? '#' }}" class="text-[#EEF2F6] hover:text-white transition"><i-data-lucide="linkedin" class="w-5 h-5"></i-data-lucide></a>
                </div>
            </div>
        </div>

        <div class="border-t border-[#1e3a5f] pt-8 flex flex-col md:flex-row justify-between items-center text-sm text-[#EEF2F6]">
            <p>{{ $settings['copyright_text'] ?? '&copy; 2026 LankaRealty. All rights reserved.' }}</p>
            <div class="flex gap-4 mt-4 md:mt-0">
                <a href="https://wa.me/{{ str_replace('+', '', $settings['whatsapp_number'] ?? '94770000000') }}" class="text-[#159B78] hover:text-white transition">WhatsApp</a>
            </div>
        </div>
    </div>
</footer>

<script>
    lucide.createIcons();
</script>
