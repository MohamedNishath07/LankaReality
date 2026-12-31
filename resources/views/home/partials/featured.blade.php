<!-- Featured Properties -->
@if ($featuredProperties->count() > 0)
<section class="py-12 lg:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col items-start gap-3 sm:flex-row sm:justify-between sm:items-end mb-8">
            <div>
                <h2 class="text-3xl font-bold text-primary mb-2">{{ $section->title ?? 'Featured Properties' }}</h2>
                <p class="text-[#182230]/70">{{ $section->description ?? 'Premium listings handpicked for you' }}</p>
            </div>
            <a href="{{ route('properties.index') }}" class="shrink-0 text-secondary font-medium hover:text-secondary-dark transition">View all</a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @foreach ($featuredProperties as $property)
                @include('properties.partials.card', ['property' => $property])
            @endforeach
        </div>
    </div>
</section>
@endif
