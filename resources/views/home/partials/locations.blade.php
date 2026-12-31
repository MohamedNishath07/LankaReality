<!-- Popular Locations -->
<section class="mk-locations mk-block">
    <div class="mk-wrap">
        <div class="mk-heading">
            <h2 class="text-3xl font-bold text-primary mb-2">{{ $section->title ?? 'Popular Locations' }}</h2>
            <p class="text-[#182230]/70">{{ $section->description ?? 'Top areas in Sri Lanka' }}</p>
        </div>
        <div class="mk-tiles">
            @foreach ($provinces as $province)
                <a href="{{ route('properties.index', ['province' => $province->id]) }}" class="mk-tile">
                    <x-marketplace-icon name="map-pin"/>
                    <h3 class="text-lg font-bold text-primary mb-1">{{ $province->name }}</h3>
                    <p class="text-xs text-[#182230]/50">{{ $province->districts->count() }} districts</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
