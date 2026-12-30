<!-- Popular Locations -->
<section class="py-12 lg:py-16 bg-[#EEF2F6]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-primary mb-2">{{ $section->title ?? 'Popular Locations' }}</h2>
            <p class="text-[#182230]/70">{{ $section->description ?? 'Top areas in Sri Lanka' }}</p>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach ($provinces as $province)
                <a href="{{ route('properties.index', ['province' => $province->id]) }}" class="group block p-6 bg-white border border-[#EEF2F6] rounded-2xl hover:border-secondary hover:shadow-md transition">
                    <i-data-lucide="map-pin" class="w-10 h-10 mx-auto mb-3 text-secondary group-hover:text-secondary-dark transition"></i-data-lucide>
                    <h3 class="text-lg font-bold text-primary mb-1">{{ $province->name }}</h3>
                    <p class="text-xs text-[#182230]/50">{{ $province->districts->count() }} districts</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
