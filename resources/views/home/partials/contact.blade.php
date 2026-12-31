<!-- Contact Info -->
<section class="mk-contact mk-block">
    <div class="mk-wrap">
        <div class="mk-heading">
            <h2 class="text-3xl font-bold text-primary mb-2">{{ $section->title }}</h2>
            <p class="text-[#182230]/70">{{ $section->description }}</p>
        </div>
        <div class="grid md:grid-cols-3 gap-8">
            <div class="p-8 bg-white border border-[#EEF2F6] rounded-2xl">
                <x-marketplace-icon name="phone"/>
                <h3 class="text-lg font-bold text-primary mb-2">Phone</h3>
                <p class="text-[#182230]/70">{{ $settings['contact_phone'] ?? '+94770000000' }}</p>
            </div>
            <div class="p-8 bg-white border border-[#EEF2F6] rounded-2xl">
                <x-marketplace-icon name="mail"/>
                <h3 class="text-lg font-bold text-primary mb-2">{{ $settings['website_name'] ?? 'LankaRealty' }}</h3>
                <p class="text-[#182230]/70">{{ $settings['contact_email'] ?? 'info@LankaRealty.com' }}</p>
            </div>
            <div class="p-8 bg-white border border-[#EEF2F6] rounded-2xl">
                <x-marketplace-icon name="map-pin"/>
                <h3 class="text-lg font-bold text-primary mb-2">Address</h3>
                <p class="text-[#182230]/70">{{ $settings['address'] ?? 'Colombo, Sri Lanka' }}</p>
            </div>
        </div>
    </div>
</section>
