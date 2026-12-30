@extends('layouts.app')

@section('title')
@section('description', 'Find premium properties for sale and rent across Sri Lanka.')

@section('content')
<!-- Hero Section -->
<section class="bg-primary text-white py-16 lg:py-24 overflow-hidden">
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid md:grid-cols-2 gap-12 items-center">
            <div>
                <h1 class="text-4xl lg:text-6xl font-bold mb-6 leading-tight">
                    Find Your <span class="text-secondary">Dream Property</span> in Sri Lanka
                </h1>
                <p class="text-[#EEF2F6] text-lg lg:text-xl mb-8 max-w-lg leading-relaxed">
                    Premium real estate marketplace. Discover homes, apartments, land, and commercial properties across all provinces.
                </p>
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="{{ route('properties.index') }}" class="inline-block bg-secondary hover:bg-secondary-dark text-white px-8 py-4 rounded-xl font-semibold text-lg transition shadow-lg">Search Properties</a>
                    <a href="{{ route('property-requests.create') }}" class="inline-block border border-secondary text-secondary hover:bg-secondary hover:text-white px-8 py-4 rounded-xl font-semibold text-lg transition">List Your Property</a>
                </div>
            </div>
            <div class="relative h-80 lg:h-96 rounded-3xl overflow-hidden shadow-2xl border border-white/10">
                <img src="https://placehold.co/800x800?text=Premium+Property" alt="Hero Property" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-primary/90 to-transparent flex items-end p-8">
                    <div>
                        <h3 class="text-2xl font-bold text-white mb-1">Luxury Apartment, Colombo</h3>
                        <p class="text-secondary font-semibold">LKR 45,000,000</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Advertisement Slideshow -->
@if ($ads->count() > 0)
<section class="py-12 lg:py-16 bg-[#EEF2F6]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-10">
            <h2 class="text-3xl font-bold text-primary mb-2">Featured Advertisements</h2>
            <p class="text-[#182230]/70">Promoted listings from our partners</p>
        </div>
        <div class="relative group">
            <div class="relative overflow-hidden rounded-3xl border border-primary/20 bg-white shadow-sm aspect-video" x-data="{ 
                current: 0, 
                interval: {{ $slideshowDuration }} * 1000, 
                autoplay: {{ $settings['ad_slideshow_autoplay'] ?? 'true' }},
                timer: null,
                init() {
                    this.startTimer();
                },
                startTimer() {
                    if (!this.autoplay) return;
                    this.timer = setInterval(() => this.next(), this.interval);
                },
                stopTimer() {
                    if (this.timer) clearInterval(this.timer);
                },
                next() {
                    this.current = (this.current + 1) % $refs.slides.length;
                    this.stopTimer();
                    this.startTimer();
                },
                prev() {
                    this.current = (this.current - 1 + $refs.slides.length) % $refs.slides.length;
                    this.stopTimer();
                    this.startTimer();
                },
                goTo(index) {
                    this.current = index;
                    this.stopTimer();
                    this.startTimer();
                }
            } @if ($settings['ad_slideshow_autoplay'] ?? true) x-on:mouseenter="stopTimer" x-on:mouseleave="startTimer" @endif>
                <div class="flex transition-transform duration-700 ease-in-out" :style="'transform: translateX(-' + (current * 100) + '%)'">
                    <template x-for="ad in @js($ads)" :key="ad.id">
                        <div ref="slides" class="min-w-full flex flex-col items-center justify-center p-4 lg:p-8">
                            <div class="relative w-full max-w-4xl aspect-[16/9] rounded-2xl overflow-hidden shadow-xl border border-[#EEF2F6] mx-auto">
                                <img :src="ad.image_path ? '/storage/' + ad.image_path : 'https://placehold.co/1200x675?text=Ad'" :alt="ad.title" class="w-full h-full object-cover">
                            </div>
                            <h3 class="text-xl lg:text-2xl font-bold text-primary mt-6 mb-2 text-center" x-text="ad.title"></h3>
                            <p class="text-[#182230]/70 text-lg mb-6 max-w-xl text-center" x-text="ad.description"></p>
                            <a :href="ad.destination_link || '/properties'" class="bg-primary text-white px-8 py-3 rounded-xl font-semibold hover:bg-primary-dark transition inline-block">@{{ ad.button_text || 'View Details' }}</a>
                        </div>
                    </template>
                </div>

                <!-- Navigation Buttons -->
                <button @click="prev()" class="absolute left-4 top-1/2 -translate-y-1/2 z-10 bg-black/20 hover:bg-black/40 text-white px-4 py-2 rounded-full text-xl transition group-hover:bg-black/60">
                    &lt;
                </button>
                <button @click="next()" class="absolute right-4 top-1/2 -translate-y-1/2 z-10 bg-black/20 hover:bg-black/40 text-white px-4 py-2 rounded-full text-xl transition group-hover:bg-black/60">
                    &gt;
                </button>

                <!-- Dot Indicators -->
                <div class="flex justify-center gap-2 mt-6">
                    <template x-for="(ad, index) in $refs.slides" :key="index">
                        <button @click="goTo(index)" :class="current === index ? 'bg-primary w-3' : 'bg-primary/30 w-2'" class="h-2 rounded-full transition"></button>
                    </template>
                </div>
            </div>
        </div>
    </div>
</section>
@endif

<!-- Advanced Search -->
<section class="bg-white py-12 lg:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-primary mb-2">Advanced Property Search</h2>
            <p class="text-[#182230]/70">Find properties by location, price, bedrooms, and more.</p>
        </div>
        <form action="{{ route('properties.index') }}" method="GET" class="bg-[#EEF2F6] p-6 lg:p-8 rounded-3xl shadow-sm space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
                <div>
                    <label class="block text-xs font-medium text-[#182230] mb-1">Purpose</label>
                    <select name="purpose" class="w-full px-3 py-2.5 bg-white border border-[#EEF2F6] rounded-lg text-sm focus:ring-2 focus:ring-secondary focus:border-secondary outline-none">
                        <option value="">Any</option>
                        <option value="sale" {{ request('purpose') === 'sale' ? 'selected' : '' }}>For Sale</option>
                        <option value="rent" {{ request('purpose') === 'rent' ? 'selected' : '' }}>For Rent</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#182230] mb-1">Category</label>
                    <select name="category" class="w-full px-3 py-2.5 bg-white border border-[#EEF2F6] rounded-lg text-sm focus:ring-2 focus:ring-secondary focus:border-secondary outline-none">
                        <option value="">Any</option>
                        <option value="land" {{ request('category') === 'land' ? 'selected' : '' }}>Land</option>
                        <option value="house" {{ request('category') === 'house' ? 'selected' : '' }}>House</option>
                        <option value="apartment" {{ request('category') === 'apartment' ? 'selected' : '' }}>Apartment</option>
                        <option value="commercial" {{ request('category') === 'commercial' ? 'selected' : '' }}>Commercial</option>
                        <option value="other" {{ request('category') === 'other' ? 'selected' : '' }}>Other</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#182230] mb-1">Province</label>
                    <select name="province" id="province-filter" class="w-full px-3 py-2.5 bg-white border border-[#EEF2F6] rounded-lg text-sm focus:ring-2 focus:ring-secondary focus:border-secondary outline-none">
                        <option value="">Any</option>
                        @foreach ($provinces as $province)
                            <option value="{{ $province->id }}" {{ request('province') == $province->id ? 'selected' : '' }}>{{ $province->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#182230] mb-1">District</label>
                    <select name="district" id="district-filter" class="w-full px-3 py-2.5 bg-white border border-[#EEF2F6] rounded-lg text-sm focus:ring-2 focus:ring-secondary focus:border-secondary outline-none">
                        <option value="">Any</option>
                    </select>
                </div>
                <div class="flex items-end">
                    <button type="submit" class="w-full bg-primary text-white py-2.5 rounded-lg font-semibold hover:bg-primary-dark transition">Search</button>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 pt-4">
                <div>
                    <label class="block text-xs font-medium text-[#182230] mb-1">Min Price (LKR)</label>
                    <input type="number" name="min_price" value="{{ old('min_price') ?? request('min_price') }}" class="w-full px-3 py-2.5 bg-white border border-[#EEF2F6] rounded-lg text-sm focus:ring-2 focus:ring-secondary focus:border-secondary outline-none" placeholder="0">
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#182230] mb-1">Max Price (LKR)</label>
                    <input type="number" name="max_price" value="{{ old('max_price') ?? request('max_price') }}" class="w-full px-3 py-2.5 bg-white border border-[#EEF2F6] rounded-lg text-sm focus:ring-2 focus:ring-secondary focus:border-secondary outline-none" placeholder="0">
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#182230] mb-1">Bedrooms</label>
                    <select name="bedrooms" class="w-full px-3 py-2.5 bg-white border border-[#EEF2F6] rounded-lg text-sm focus:ring-2 focus:ring-secondary focus:border-secondary outline-none">
                        <option value="">Any</option>
                        @for ($i = 1; $i <= 5; $i++)
                            <option value="{{ $i }}" {{ request('bedrooms') == $i ? 'selected' : '' }}>{{ $i }}</option>
                        @endfor
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#182230] mb-1">Sort By</label>
                    <select name="sort" class="w-full px-3 py-2.5 bg-white border border-[#EEF2F6] rounded-lg text-sm focus:ring-2 focus:ring-secondary focus:border-secondary outline-none">
                        <option value="latest" {{ (request('sort') ?? 'latest') === 'latest' ? 'selected' : '' }}>Latest</option>
                        <option value="oldest" {{ request('sort') === 'oldest' ? 'selected' : '' }}>Oldest</option>
                        <option value="price_low" {{ request('sort') === 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                        <option value="price_high" {{ request('sort') === 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                    </select>
                </div>
            </div>
        </form>
    </div>
</section>

<script>
    const provinceFilter = document.getElementById('province-filter');
    const districtFilter = document.getElementById('district-filter');
    const districtsData = @js($provinces->map(function ($p) {
        return [
            'id' => $p->id,
            'name' => $p->name,
            'districts' => $p->districts->map(function ($d) {
                return ['id' => $d->id, 'name' => $d->name];
            }),
        ];
    }));

    provinceFilter?.addEventListener('change', function () {
        const provinceId = parseInt(this.value);
        districtFilter.innerHTML = '<option value="">Any</option>';
        if (provinceId) {
            const province = districtsData.find(d => d.id === provinceId);
            province.districts.forEach(d => {
                const opt = document.createElement('option');
                opt.value = d.id;
                opt.textContent = d.name;
                districtFilter.appendChild(opt);
            });
        }
    });
</script>

<!-- Featured Properties -->
@if ($featuredProperties->count() > 0)
<section class="py-12 lg:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-end mb-8">
            <div>
                <h2 class="text-3xl font-bold text-primary mb-2">Featured Properties</h2>
                <p class="text-[#182230]/70">Premium listings handpicked for you</p>
            </div>
            <a href="{{ route('properties.index') }}" class="text-secondary font-medium hover:text-secondary-dark transition">View all</a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach ($featuredProperties as $property)
                @include('properties.partials.card', ['property' => $property])
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Latest Properties -->
<section class="bg-[#EEF2F6] py-12 lg:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-end mb-8">
            <div>
                <h2 class="text-3xl font-bold text-primary mb-2">Latest Properties</h2>
                <p class="text-[#182230]/70">Recently added listings</p>
            </div>
            <a href="{{ route('properties.index') }}" class="text-secondary font-medium hover:text-secondary-dark transition">View all</a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach ($latestProperties as $property)
                @include('properties.partials.card', ['property' => $property])
            @endforeach
        </div>
    </div>
</section>

<!-- Property Categories -->
<section class="py-12 lg:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-primary mb-2">Property Categories</h2>
            <p class="text-[#182230]/70">Browse properties by type</p>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4">
            @foreach ([
                'land' => 'Land',
                'house' => 'House',
                'apartment' => 'Apartment',
                'commercial' => 'Commercial Property',
                'other' => 'Other Property',
            ] as $key => $label)
                <a href="{{ route('properties.index', ['category' => $key]) }}" class="group block p-6 bg-white border border-[#EEF2F6] rounded-2xl text-center hover:border-secondary hover:shadow-md transition">
                    <i-data-lucide="{{ $key === 'house' ? 'home' : ($key === 'apartment' ? 'building' : ($key === 'land' ? 'landmark' : ($key === 'commercial' ? 'store' : 'package'))) }}" class="w-10 h-10 mx-auto mb-3 text-secondary group-hover:text-secondary-dark transition"></i-data-lucide>
                    <span class="font-semibold text-[#182230]">{{ $label }}</span>
                </a>
            @endforeach
        </div>
    </div>
</section>

<!-- Why Choose Us -->
<section class="py-12 lg:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-primary mb-2">Why Choose Us</h2>
            <p class="text-[#182230]/70">Trusted real estate services across Sri Lanka</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach ([
                ['icon' => 'shield-check', 'title' => 'Verified Listings', 'desc' => 'All properties are verified and approved by our team.'],
                ['icon' => 'clock', 'title' => 'Fast Approval', 'desc' => 'Quick property submission and approval process.'],
                ['icon' => 'dollar-sign', 'title' => 'Best Prices', 'desc' => 'Competitive prices for sale and rent.'],
            ] as $item)
                <div class="p-8 bg-white border border-[#EEF2F6] rounded-2xl text-center hover:shadow-lg transition">
                    <i-data-lucide="{{ $item['icon'] }}" class="w-12 h-12 mx-auto mb-4 text-secondary"></i-data-lucide>
                    <h3 class="text-xl font-bold text-primary mb-2">{{ $item['title'] }}</h3>
                    <p class="text-[#182230]/70 text-sm leading-relaxed">{{ $item['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="bg-primary text-white py-16 lg:py-20 rounded-3xl mx-6 lg:mx-20 overflow-hidden">
    <div class="max-w-5xl mx-auto px-4 text-center relative z-10">
        <h2 class="text-3xl lg:text-4xl font-bold mb-4">Ready to List Your Property?</h2>
        <p class="text-[#EEF2F6] text-lg mb-8">Submit your property advertisement and reach thousands of buyers across Sri Lanka.</p>
        <a href="{{ route('property-requests.create') }}" class="inline-block bg-secondary hover:bg-secondary-dark text-white px-10 py-4 rounded-xl font-semibold text-lg transition shadow-lg">Submit Property</a>
    </div>
</section>

<!-- Contact Info -->
<section class="py-12 lg:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid md:grid-cols-3 gap-8">
            <div class="p-8 bg-white border border-[#EEF2F6] rounded-2xl">
                <i-data-lucide="phone" class="w-8 h-8 text-secondary mb-4"></i-data-lucide>
                <h3 class="text-lg font-bold text-primary mb-2">Phone</h3>
                <p class="text-[#182230]/70">{{ $settings['contact_phone'] ?? '+94770000000' }}</p>
            </div>
            <div class="p-8 bg-white border border-[#EEF2F6] rounded-2xl">
                <i-data-lucide="mail" class="w-8 h-8 text-secondary mb-4"></i-data-lucide>
                <h3 class="text-lg font-bold text-primary mb-2">Email</h3>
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
@endsection
