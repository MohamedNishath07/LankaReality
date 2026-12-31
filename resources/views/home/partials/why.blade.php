<!-- Why Choose Us -->
<section class="mk-why mk-block">
    <div class="mk-wrap">
        <div class="mk-heading">
            <h2 class="text-3xl font-bold text-primary mb-2">{{ $section->title ?? 'Why Choose Us' }}</h2>
            <p class="text-[#182230]/70">{{ $section->description ?? 'Trusted real estate services across Sri Lanka' }}</p>
        </div>
        <div class="mk-tiles">
            @foreach ([1 => 'shield-check', 2 => 'clock', 3 => 'dollar-sign'] as $number => $icon)
                <div class="p-8 bg-white border border-[#EEF2F6] rounded-2xl text-center hover:shadow-lg transition">
                    <x-marketplace-icon :name="$icon"/>
                    <h3 class="text-xl font-bold text-primary mb-2">{{ $settings["why_{$number}_title"] }}</h3>
                    <p class="text-[#182230]/70 text-sm leading-relaxed">{{ $settings["why_{$number}_text"] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
