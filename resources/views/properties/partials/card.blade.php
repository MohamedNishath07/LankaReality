<article class="mk-card">
    <div class="mk-photo">
        @if($property->mainImage->first())
            <img loading="lazy" decoding="async" src="{{ asset('storage/'.$property->mainImage->first()->image_path) }}" alt="{{ $property->title }}">
        @else
            <x-marketplace-icon name="image"/>
        @endif
        <div class="mk-tags">
            <span>{{ $property->purpose === 'sale' ? 'For Sale' : 'For Rent' }}</span>
            @if($property->is_featured)<span>Featured</span>@endif
        </div>
    </div>
    <div class="mk-card-body">
        <strong>{{ $property->price_formatted }}</strong>
        <h3>{{ $property->title }}</h3>
        <p><x-marketplace-icon name="map-pin"/> {{ implode(', ', array_filter([$property->city, optional($property->district)->name])) }}</p>
        <div class="mk-specs">
            <span>{{ ucfirst($property->category) }}</span>
            @foreach(\App\Support\PropertyDetails::values($property) as $field => $value)
                <span>{{ $value }} {{ ['bedrooms' => 'BD', 'bathrooms' => 'BA', 'land_size' => 'land', 'building_size' => 'floor'][$field] }}</span>
            @endforeach
        </div>
        <a href="{{ route('properties.show', $property->slug) }}" aria-label="View Details for {{ $property->title }}">View Details <x-marketplace-icon name="arrow"/></a>
    </div>
</article>
