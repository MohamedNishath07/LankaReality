@extends('layouts.app')

@section('title', 'Submit Property')
@section('description', 'Submit your property advertisement for review.')

@section('content')
<section class="mk-page mk-submit">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-10">
            <h1 class="text-3xl lg:text-4xl font-bold text-primary mb-2">Submit Your Property</h1>
            <p class="text-[#182230]/70">Fill in the details below. Your submission will be reviewed and published after approval.</p>
        </div>

        @if (session('success'))
            <div class="bg-secondary/10 text-secondary px-4 py-3 rounded-lg mb-8 border border-secondary/20">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('property-requests.store') }}" method="POST" enctype="multipart/form-data" class="bg-white p-8 lg:p-12 rounded-3xl border border-[#EEF2F6] shadow-sm space-y-8">
            @csrf

            <!-- Seller Information -->
            <div>
                <h2 class="text-lg font-bold text-primary mb-6 flex items-center gap-2">
                    <span class="mk-step">01</span> Seller Information
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="mk-seller_name" class="block text-sm font-medium text-[#182230] mb-1">Full Name <span class="text-red-500">*</span></label>
                        <input id="mk-seller_name" type="text" name="seller_name" required value="{{ old('seller_name') }}" class="w-full px-3 py-2.5 bg-[#F8FAFC] border border-[#EEF2F6] rounded-lg focus:ring-2 focus:ring-secondary outline-none @error('seller_name') border-red-500 @enderror">
                        @error('seller_name') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="mk-seller_email" class="block text-sm font-medium text-[#182230] mb-1">Email Address <span class="text-red-500">*</span></label>
                        <input id="mk-seller_email" type="email" name="seller_email" required value="{{ old('seller_email') }}" class="w-full px-3 py-2.5 bg-[#F8FAFC] border border-[#EEF2F6] rounded-lg focus:ring-2 focus:ring-secondary outline-none @error('seller_email') border-red-500 @enderror">
                        @error('seller_email') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="mk-seller_phone" class="block text-sm font-medium text-[#182230] mb-1">Phone Number <span class="text-red-500">*</span></label>
                        <input id="mk-seller_phone" type="tel" name="seller_phone" required value="{{ old('seller_phone') }}" class="w-full px-3 py-2.5 bg-[#F8FAFC] border border-[#EEF2F6] rounded-lg focus:ring-2 focus:ring-secondary outline-none @error('seller_phone') border-red-500 @enderror">
                        @error('seller_phone') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="mk-seller_whatsapp" class="block text-sm font-medium text-[#182230] mb-1">WhatsApp Number</label>
                        <input id="mk-seller_whatsapp" type="tel" name="seller_whatsapp" value="{{ old('seller_whatsapp') }}" class="w-full px-3 py-2.5 bg-[#F8FAFC] border border-[#EEF2F6] rounded-lg focus:ring-2 focus:ring-secondary outline-none @error('seller_whatsapp') border-red-500 @enderror">
                        @error('seller_whatsapp') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            <!-- Property Information -->
            <div>
                <h2 class="text-lg font-bold text-primary mb-6 flex items-center gap-2">
                    <span class="mk-step">02</span> Property Information
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="mk-property_title" class="block text-sm font-medium text-[#182230] mb-1">Property Title <span class="text-red-500">*</span></label>
                        <input id="mk-property_title" type="text" name="property_title" required value="{{ old('property_title') }}" class="w-full px-3 py-2.5 bg-[#F8FAFC] border border-[#EEF2F6] rounded-lg focus:ring-2 focus:ring-secondary outline-none @error('property_title') border-red-500 @enderror">
                        @error('property_title') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="mk-category" class="block text-sm font-medium text-[#182230] mb-1">Category <span class="text-red-500">*</span></label>
                        <select id="mk-category" name="category" required class="w-full px-3 py-2.5 bg-[#F8FAFC] border border-[#EEF2F6] rounded-lg focus:ring-2 focus:ring-secondary outline-none @error('category') border-red-500 @enderror">
                            <option value="" @error('category') disabled @enderror>Select category</option>
                            <option value="land" {{ old('category') === 'land' ? 'selected' : '' }}>Land</option>
                            <option value="house" {{ old('category') === 'house' ? 'selected' : '' }}>House</option>
                            <option value="apartment" {{ old('category') === 'apartment' ? 'selected' : '' }}>Apartment</option>
                            <option value="commercial" {{ old('category') === 'commercial' ? 'selected' : '' }}>Commercial Property</option>
                            <option value="other" {{ old('category') === 'other' ? 'selected' : '' }}>Other Property</option>
                        </select>
                        @error('category') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="mk-purpose" class="block text-sm font-medium text-[#182230] mb-1">Listing Purpose <span class="text-red-500">*</span></label>
                        <select id="mk-purpose" name="purpose" required class="w-full px-3 py-2.5 bg-[#F8FAFC] border border-[#EEF2F6] rounded-lg focus:ring-2 focus:ring-secondary outline-none @error('purpose') border-red-500 @enderror">
                            <option value="" @error('purpose') disabled @enderror>Select purpose</option>
                            <option value="sale" {{ old('purpose') === 'sale' ? 'selected' : '' }}>For Sale</option>
                            <option value="rent" {{ old('purpose') === 'rent' ? 'selected' : '' }}>For Rent</option>
                        </select>
                        @error('purpose') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="mk-price" class="block text-sm font-medium text-[#182230] mb-1">Asking Price (LKR) <span class="text-red-500">*</span></label>
                        <input id="mk-price" type="number" name="price" required value="{{ old('price') }}" class="w-full px-3 py-2.5 bg-[#F8FAFC] border border-[#EEF2F6] rounded-lg focus:ring-2 focus:ring-secondary outline-none @error('price') border-red-500 @enderror">
                        @error('price') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="md:col-span-2">
                        <label for="mk-description" class="block text-sm font-medium text-[#182230] mb-1">Property Description <span class="text-red-500">*</span></label>
                        <textarea id="mk-description" name="description" rows="4" required class="w-full px-3 py-2.5 bg-[#F8FAFC] border border-[#EEF2F6] rounded-lg focus:ring-2 focus:ring-secondary outline-none @error('description') border-red-500 @enderror">{{ old('description') }}</textarea>
                        @error('description') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="md:col-span-2">
                        <label for="mk-additional_features" class="block text-sm font-medium text-[#182230] mb-1">Additional Features</label>
                        <input id="mk-additional_features" type="text" name="additional_features" value="{{ old('additional_features') }}" placeholder="e.g. Parking, Garden, Pool" class="w-full px-3 py-2.5 bg-[#F8FAFC] border border-[#EEF2F6] rounded-lg focus:ring-2 focus:ring-secondary outline-none">
                    </div>
                    <x-property-details />
                </div>
            </div>

            <!-- Property Location -->
            <div>
                <h2 class="text-lg font-bold text-primary mb-6 flex items-center gap-2">
                    <span class="mk-step">03</span> Property Location
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label for="province-select" class="block text-sm font-medium text-[#182230] mb-1">Province</label>
                        <select name="province_id" id="province-select" class="w-full px-3 py-2.5 bg-[#F8FAFC] border border-[#EEF2F6] rounded-lg focus:ring-2 focus:ring-secondary outline-none">
                            <option value="">Select province</option>
                            @foreach ($provinces as $province)
                                <option value="{{ $province->id }}" {{ old('province_id') == $province->id ? 'selected' : '' }}>{{ $province->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="district-select" class="block text-sm font-medium text-[#182230] mb-1">District</label>
                        <select name="district_id" id="district-select" class="w-full px-3 py-2.5 bg-[#F8FAFC] border border-[#EEF2F6] rounded-lg focus:ring-2 focus:ring-secondary outline-none">
                            <option value="">Select district</option>
                        </select>
                    </div>
                    <div>
                        <label for="mk-city" class="block text-sm font-medium text-[#182230] mb-1">City/Town <span class="text-red-500">*</span></label>
                        <input id="mk-city" type="text" name="city" required value="{{ old('city') }}" class="w-full px-3 py-2.5 bg-[#F8FAFC] border border-[#EEF2F6] rounded-lg focus:ring-2 focus:ring-secondary outline-none @error('city') border-red-500 @enderror">
                        @error('city') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="md:col-span-3">
                        <label for="mk-address" class="block text-sm font-medium text-[#182230] mb-1">Address</label>
                        <input id="mk-address" type="text" name="address" value="{{ old('address') }}" placeholder="Street address, building name, etc." class="w-full px-3 py-2.5 bg-[#F8FAFC] border border-[#EEF2F6] rounded-lg focus:ring-2 focus:ring-secondary outline-none">
                    </div>
                    <div class="md:col-span-3">
                        <label for="mk-google_maps_location" class="block text-sm font-medium text-[#182230] mb-1">Google Maps Location (optional)</label>
                        <input id="mk-google_maps_location" type="url" name="google_maps_location" value="{{ old('google_maps_location') }}" placeholder="https://maps.google.com/..." class="w-full px-3 py-2.5 bg-[#F8FAFC] border border-[#EEF2F6] rounded-lg focus:ring-2 focus:ring-secondary outline-none">
                    </div>
                </div>
            </div>

            <!-- Property Images -->
            <div>
                <h2 class="text-lg font-bold text-primary mb-6 flex items-center gap-2">
                    <span class="mk-step">04</span> Property Images
                </h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="mk-main_image" class="block text-sm font-medium text-[#182230] mb-1">Main Property Image <span class="text-red-500">*</span></label>
                        <input id="mk-main_image" type="file" name="main_image" required accept="image/jpeg,image/png,image/jpg,image/webp,image/*" class="w-full px-3 py-2.5 bg-[#F8FAFC] border border-[#EEF2F6] rounded-lg focus:ring-2 focus:ring-secondary outline-none @error('main_image') border-red-500 @enderror">
                        @error('main_image') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="mk-additional_images" class="block text-sm font-medium text-[#182230] mb-1">Additional Images</label>
                        <input id="mk-additional_images" type="file" name="additional_images[]" multiple accept="image/jpeg,image/png,image/jpg,image/webp,image/*" class="w-full px-3 py-2.5 bg-[#F8FAFC] border border-[#EEF2F6] rounded-lg focus:ring-2 focus:ring-secondary outline-none @error('additional_images') border-red-500 @enderror">
                        @error('additional_images') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                        <p class="text-xs text-[#182230]/50 mt-1">Select multiple images. Max 5MB each.</p>
                    </div>
                </div>
            </div>

            <!-- Terms -->
            <div class="flex items-start gap-3">
                <input type="checkbox" name="terms" aria-labelledby="mk-terms" required class="mt-0.5 w-4 h-4 text-secondary border-[#EEF2F6] rounded focus:ring-secondary">
                <div id="mk-terms" class="text-sm leading-relaxed">
                    I agree to the <a href="#" class="text-secondary hover:underline">terms and conditions</a> and confirm that the information provided is accurate.
                </div>
            </div>

            <div class="pt-4">
                <button type="submit" class="w-full bg-primary text-white py-4 rounded-xl font-semibold text-lg hover:bg-primary-dark transition shadow-lg">
                    Submit Property Request
                </button>
            </div>
        </form>
    </div>
</section>

<script>
    const provinceSelect = document.getElementById('province-select');
    const districtSelect = document.getElementById('district-select');
    const districtsData = @js($provinces->map(function ($p) {
        return [
            'id' => $p->id,
            'name' => $p->name,
            'districts' => $p->districts->map(function ($d) {
                return ['id' => $d->id, 'name' => $d->name];
            }),
        ];
    }));

    provinceSelect?.addEventListener('change', function () {
        const provinceId = parseInt(this.value);
        districtSelect.innerHTML = '<option value="">Select district</option>';
        if (provinceId) {
            const province = districtsData.find(d => d.id === provinceId);
            province.districts.forEach(d => {
                const opt = document.createElement('option');
                opt.value = d.id;
                opt.textContent = d.name;
                if (@js(old('district_id')) == d.id) opt.selected = true;
                districtSelect.appendChild(opt);
            });
        }
    });
    if (provinceSelect?.value) provinceSelect.dispatchEvent(new Event('change'));
</script>
@endsection
