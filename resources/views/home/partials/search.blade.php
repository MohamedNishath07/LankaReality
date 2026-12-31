<section class="mk-search">
    <div class="mk-wrap">
        <h2>{{ $section->title ?? 'Advanced Property Search' }}</h2>
        <p>{{ $section->description ?? 'Find properties by location, price, bedrooms, and more.' }}</p>
        <form action="{{ route('properties.index') }}" method="GET">
            <div class="mk-search-grid">
                <div>
                    <label for="mk-purpose">Purpose</label>
                    <select id="mk-purpose" name="purpose">
                        <option value="">Any</option>
                        <option value="sale" {{ request('purpose') === 'sale' ? 'selected' : '' }}>For Sale</option>
                        <option value="rent" {{ request('purpose') === 'rent' ? 'selected' : '' }}>For Rent</option>
                    </select>
                </div>
                <div>
                    <label for="mk-category">Category</label>
                    <select id="mk-category" name="category">
                        <option value="">Any</option>
                        <option value="land" {{ request('category') === 'land' ? 'selected' : '' }}>Land</option>
                        <option value="house" {{ request('category') === 'house' ? 'selected' : '' }}>House</option>
                        <option value="apartment" {{ request('category') === 'apartment' ? 'selected' : '' }}>Apartment</option>
                        <option value="commercial" {{ request('category') === 'commercial' ? 'selected' : '' }}>Commercial</option>
                        <option value="other" {{ request('category') === 'other' ? 'selected' : '' }}>Other</option>
                    </select>
                </div>
                <div>
                    <label for="province-filter">Province</label>
                    <select name="province" id="province-filter">
                        <option value="">Any</option>
                        @foreach ($provinces as $province)
                            <option value="{{ $province->id }}" {{ request('province') == $province->id ? 'selected' : '' }}>{{ $province->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="district-filter">District</label>
                    <select name="district" id="district-filter">
                        <option value="">Any</option>
                    </select>
                </div>
            </div>
            <button class="mk-filters" type="button" aria-expanded="false" aria-controls="more-filters">
                <x-marketplace-icon name="filters"/> More filters
            </button>
            <div class="mk-search-grid" id="more-filters" @if(!request()->anyFilled(['min_price', 'max_price', 'bedrooms', 'sort'])) hidden @endif>
                <div>
                    <label for="mk-min_price">Min Price (LKR)</label>
                    <input id="mk-min_price" type="number" name="min_price" value="{{ old('min_price') ?? request('min_price') }}"  placeholder="0">
                </div>
                <div>
                    <label for="mk-max_price">Max Price (LKR)</label>
                    <input id="mk-max_price" type="number" name="max_price" value="{{ old('max_price') ?? request('max_price') }}"  placeholder="0">
                </div>
                <div>
                    <label for="mk-bedrooms">Bedrooms</label>
                    <select id="mk-bedrooms" name="bedrooms">
                        <option value="">Any</option>
                        @for ($i = 1; $i <= 5; $i++)
                            <option value="{{ $i }}" {{ request('bedrooms') == $i ? 'selected' : '' }}>{{ $i }}</option>
                        @endfor
                    </select>
                </div>
                <div>
                    <label for="mk-sort">Sort By</label>
                    <select id="mk-sort" name="sort">
                        <option value="latest" {{ (request('sort') ?? 'latest') === 'latest' ? 'selected' : '' }}>Latest</option>
                        <option value="oldest" {{ request('sort') === 'oldest' ? 'selected' : '' }}>Oldest</option>
                        <option value="price_low" {{ request('sort') === 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                        <option value="price_high" {{ request('sort') === 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                    </select>
                </div>
            </div>
            <button type="submit" class="mk-action"><x-marketplace-icon name="search"/> Search</button>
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
    if (provinceFilter.value) {
        provinceFilter.dispatchEvent(new Event('change'));
        districtFilter.value = @js(request('district', ''));
    }
</script>
