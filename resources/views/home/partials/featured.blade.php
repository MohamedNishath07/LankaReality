<!-- Featured Properties -->
@if ($featuredProperties->count() > 0)
<section class="mk-featured mk-block">
    <div class="mk-wrap">
        <div class="mk-heading mk-split">
            <div>
                <h2 class="text-3xl font-bold text-primary mb-2">{{ $section->title ?? 'Featured Properties' }}</h2>
                <p class="text-[#182230]/70">{{ $section->description ?? 'Premium listings handpicked for you' }}</p>
            </div>
            <a href="{{ route('properties.index') }}" class="shrink-0 text-secondary font-medium hover:text-secondary-dark transition">View all <x-marketplace-icon name="arrow"/></a>
        </div>
        <div class="mk-listings">
            @foreach ($featuredProperties as $property)
                @include('properties.partials.card', ['property' => $property])
            @endforeach
        </div>
    </div>
</section>
@endif
