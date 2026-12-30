<!-- Property Categories -->
<section class="py-12 lg:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-primary mb-2">{{ $section->title ?? 'Property Categories' }}</h2>
            <p class="text-[#182230]/70">{{ $section->description ?? 'Browse properties by type' }}</p>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4">
            @foreach ([
                'land' => 'Land',
                'house' => 'House',
                'apartment' => 'Apartment',
                'commercial' => 'Commercial Property',
                'other' => 'Other Property',
            ] as $key => $label)
                <a href="{{ route('properties.index', ['category' => $key]) }}" class="group block p-6 bg-white border border-[#EEF2F6] rounded-2xl text-center hover:border-secondary hover:shadow-md transition">
                    <i-data-lucide="{{ $key === 'house' ? 'home' : ($key === 'apartment' ? 'building' : ($key === 'land' ? 'landmark' : ($key === 'commercial' ? 'store' : 'package'))) }}" class="w-10 h-10 mx-auto mb-3 text-secondary group-hover:text-secondary-dark transition"></i-data-lucide>
                    <span class="font-semibold text-[#182230]">{{ $label }}</span>
                </a>
            @endforeach
        </div>
    </div>
</section>
