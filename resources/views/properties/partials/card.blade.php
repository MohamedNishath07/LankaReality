<div class="group bg-white border border-[#EEF2F6] rounded-2xl overflow-hidden hover:shadow-xl transition shadow-sm">
    <div class="relative h-48 overflow-hidden">
        <img src="{{ $property->mainImage->first() ? asset('storage/' . $property->mainImage->first()->image_path) : 'https://placehold.co/400x300?text=Property' }}" alt="{{ $property->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
        @if ($property->is_featured)
            <span class="absolute top-3 left-3 bg-[#159B78] text-white text-xs font-bold px-2 py-1 rounded">Featured</span>
        @endif
        <span class="absolute top-3 right-3 bg-[#142B45] text-white text-xs font-bold px-3 py-1.5 rounded">{{ $property->purpose === 'sale' ? 'For Sale' : 'For Rent' }}</span>
    </div>
    <div class="p-5">
        <div class="flex justify-between items-start mb-2">
            <h3 class="text-lg font-bold text-[#142B45] group-hover:text-[#159B78] transition line-clamp-1">{{ $property->title }}</h3>
            <span class="text-[#159B78] font-bold">{{ $property->price_formatted }}</span>
        </div>
        <p class="text-[#182230]/60 text-sm mb-3 line-clamp-2">{{ $property->city }}, {{ optional($property->district)->name ?? '' }}</p>
        <div class="flex gap-4 text-xs text-[#182230]/70 mb-3">
            <span class="flex items-center gap-1"><i-data-lucide="bed" class="w-3 h-3"></i-data-lucide>{{ $property->bedrooms ?? '—' }} BD</span>
            <span class="flex items-center gap-1"><i-data-lucide="bath" class="w-3 h-3"></i-data-lucide>{{ $property->bathrooms ?? '—' }} BA</span>
            @if ($property->land_size)
                <span class="flex items-center gap-1"><i-data-lucide="maximize" class="w-3 h-3"></i-data-lucide>{{ $property->land_size }} sq ft</span>
            @endif
        </div>
        <a href="{{ route('properties.show', $property->slug) }}" class="block w-full text-center bg-[#142B45] text-white py-2.5 rounded-xl font-semibold hover:bg-[#0e2034] transition text-sm">View Details</a>
    </div>
</div>
