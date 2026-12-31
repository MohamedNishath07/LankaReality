<!-- Why Choose Us -->
<section class="py-12 lg:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-primary mb-2">{{ $section->title ?? 'Why Choose Us' }}</h2>
            <p class="text-[#182230]/70">{{ $section->description ?? 'Trusted real estate services across Sri Lanka' }}</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach ([1 => 'shield-check', 2 => 'clock', 3 => 'dollar-sign'] as $number => $icon)
                <div class="p-8 bg-white border border-[#EEF2F6] rounded-2xl text-center hover:shadow-lg transition">
                    <i-data-lucide="{{ $icon }}" class="w-12 h-12 mx-auto mb-4 text-secondary"></i-data-lucide>
                    <h3 class="text-xl font-bold text-primary mb-2">{{ $settings["why_{$number}_title"] }}</h3>
                    <p class="text-[#182230]/70 text-sm leading-relaxed">{{ $settings["why_{$number}_text"] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
