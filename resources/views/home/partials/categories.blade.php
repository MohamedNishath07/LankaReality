<!-- Property Categories -->
<section class="mk-categories mk-block">
    <div class="mk-wrap">
        <div class="mk-heading">
            <h2 class="text-3xl font-bold text-primary mb-2">{{ $section->title ?? 'Property Categories' }}</h2>
            <p class="text-[#182230]/70">{{ $section->description ?? 'Browse properties by type' }}</p>
        </div>
        <div class="mk-tiles">
            @foreach (['land', 'house', 'apartment', 'commercial', 'other'] as $key)
                @continue(empty($settings['category_'.$key]))
                <a href="{{ route('properties.index', ['category' => $key]) }}" class="mk-tile">
                    <span class="mk-disc"><x-marketplace-icon :name="$key"/></span>
                    <span class="font-semibold text-[#182230]">{{ $settings['category_'.$key] }}</span>
                </a>
            @endforeach
        </div>
    </div>
</section>
