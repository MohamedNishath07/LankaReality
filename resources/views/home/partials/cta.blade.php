<!-- Call to Action -->
<section class="mk-cta bg-[#142B45] text-white py-10 sm:py-16 lg:py-20 rounded-3xl mx-4 sm:mx-6 lg:mx-20 overflow-hidden">
    <div class="max-w-5xl mx-auto px-4 text-center relative z-10">
        <h2 class="text-3xl lg:text-4xl font-bold mb-4">{{ $section->title ?? 'Ready to List Your Property?' }}</h2>
        <p class="text-[#EEF2F6] text-lg mb-8">{{ $section->description ?? 'Submit your property advertisement and reach thousands of buyers across Sri Lanka.' }}</p>
        <a href="{{ $settings['cta_url'] }}" class="inline-block bg-[#159B78] hover:bg-[#128a6a] text-white px-5 sm:px-10 py-4 rounded-xl font-semibold text-lg transition shadow-lg">{{ $settings['cta_label'] }}</a>
    </div>
</section>
