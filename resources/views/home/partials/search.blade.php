<!-- Advanced Search -->
<section class="bg-white py-12 lg:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-primary mb-2">{{ $section->title ?? 'Advanced Property Search' }}</h2>
            <p class="text-[#182230]/70">{{ $section->description ?? 'Find properties by location, price, bedrooms, and more.' }}</p>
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
