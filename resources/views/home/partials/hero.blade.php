<!-- Hero Section -->
@php
    $primaryColor = $settings['primary_color'] ?? '#142B45';
    $secondaryColor = $settings['secondary_color'] ?? '#159B78';
@endphp
<section class="bg-[#142B45] text-white py-16 lg:py-24 overflow-hidden">
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid md:grid-cols-2 gap-12 items-center">
            <div>
                <h1 class="text-4xl lg:text-6xl font-bold mb-6 leading-tight">
                    {{ $section->title ?? 'Find Your Dream Property in Sri Lanka' }}
                </h1>
                <p class="text-[#EEF2F6] text-lg lg:text-xl mb-8 max-w-lg leading-relaxed">
                    {{ $section->description ?? 'Premium real estate marketplace. Discover homes, apartments, land, and commercial properties across all provinces.' }}
                </p>
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="{{ route('properties.index') }}" class="inline-block bg-[#159B78] hover:bg-[#128a6a] text-white px-8 py-4 rounded-xl font-semibold text-lg transition shadow-lg">Search Properties</a>
                    <a href="{{ route('property-requests.create') }}" class="inline-block border border-[#159B78] text-[#159B78] hover:bg-[#159B78] hover:text-white px-8 py-4 rounded-xl font-semibold text-lg transition">List Your Property</a>
                </div>
            </div>
            <div class="relative h-80 lg:h-96 rounded-3xl overflow-hidden shadow-2xl border border-white/10">
                @if($section->image_path)
                    <img src="{{ asset('storage/' . $section->image_path) }}" alt="{{ $section->title }}" class="w-full h-full object-cover">
                @else
                    <img src="https://placehold.co/800x800?text=Premium+Property" alt="Hero Property" class="w-full h-full object-cover">
                @endif
                <div class="absolute inset-0 bg-gradient-to-t from-[#142B45]/90 to-transparent flex items-end p-8">
                    <div>
                        <h3 class="text-2xl font-bold text-white mb-1">{{ $section->content ?? 'Luxury Apartment, Colombo' }}</h3>
                        <p class="text-secondary font-semibold">{{ $settings['contact_phone'] ?? '+94770000000' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
