<!-- Contact Info -->
<section class="py-12 lg:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-primary mb-2">{{ $section->title }}</h2>
            <p class="text-[#182230]/70">{{ $section->description }}</p>
        </div>
        <div class="grid md:grid-cols-3 gap-8">
            <div class="p-8 bg-white border border-[#EEF2F6] rounded-2xl">
                <i-data-lucide="phone" class="w-8 h-8 text-secondary mb-4"></i-data-lucide>
                <h3 class="text-lg font-bold text-primary mb-2">Phone</h3>
                <p class="text-[#182230]/70">{{ $settings['contact_phone'] ?? '+94770000000' }}</p>
            </div>
            <div class="p-8 bg-white border border-[#EEF2F6] rounded-2xl">
                <i-data-lucide="mail" class="w-8 h-8 text-secondary mb-4"></i-data-lucide>
                <h3 class="text-lg font-bold text-primary mb-2">{{ $settings['website_name'] ?? 'LankaRealty' }}</h3>
                <p class="text-[#182230]/70">{{ $settings['contact_email'] ?? 'info@LankaRealty.com' }}</p>
            </div>
            <div class="p-8 bg-white border border-[#EEF2F6] rounded-2xl">
                <i-data-lucide="map-pin" class="w-8 h-8 text-secondary mb-4"></i-data-lucide>
                <h3 class="text-lg font-bold text-primary mb-2">Address</h3>
                <p class="text-[#182230]/70">{{ $settings['address'] ?? 'Colombo, Sri Lanka' }}</p>
            </div>
        </div>
    </div>
</section>
