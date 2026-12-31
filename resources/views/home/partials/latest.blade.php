<!-- Latest Properties -->
@if ($latestProperties->count() > 0)
<section class="mk-latest mk-block">
    <div class="mk-wrap">
        <div class="mk-heading mk-split">
            <div>
                <h2 class="text-3xl font-bold text-primary mb-2">{{ $section->title ?? 'Latest Properties' }}</h2>
                <p class="text-[#182230]/70">{{ $section->description ?? 'Recently added listings' }}</p>
            </div>
            <a href="{{ route('properties.index') }}" class="shrink-0 text-secondary font-medium hover:text-secondary-dark transition">View all <x-marketplace-icon name="arrow"/></a>
        </div>
        <div class="mk-listings">
            @foreach ($latestProperties as $property)
                @include('properties.partials.card', ['property' => $property])
            @endforeach
        </div>
    </div>
</section>
@endif
