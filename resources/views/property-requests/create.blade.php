@extends('layouts.app')

@section('title', 'Submit Property')
@section('description', 'Submit your property advertisement for review.')

@section('content')
<section class="py-8 lg:py-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-10">
            <h1 class="text-3xl lg:text-4xl font-bold text-[#142B45] mb-2">Submit Your Property</h1>
            <p class="text-[#182230]/70">Fill in the details below. Your submission will be reviewed and published after approval.</p>
        </div>

        @if (session('success'))
            <div class="bg-[#159B78]/10 text-[#159B78] px-4 py-3 rounded-lg mb-8 border border-[#159B78]/20">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('property-requests.store') }}" method="POST" enctype="multipart/form-data" class="bg-white p-8 lg:p-12 rounded-3xl border border-[#EEF2F6] shadow-sm space-y-8">
            @csrf

            <!-- Seller Information -->
            <div>
                <h2 class="text-lg font-bold text-[#142B45] mb-6 flex items-center gap-2 whitespace-nowrap">
                    <i data-lucide="user" class="w-5 h-5"></i> Seller Information
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-[#182230] mb-1">Full Name <span class="text-red-500">*</span></label>
                        <input type="text" name="seller_name" required value="{{ old('seller_name') }}" class="w-full px-3 py-2.5 bg-[#F8FAFC] border border-[#EEF2F6] rounded-lg focus:ring-2 focus:ring-[#159B78] outline-none @error('seller_name') border-red-500 @enderror">
                        @error('seller_name') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-[#182230] mb-1">Email Address <span class="text-red-500">*</span></label>
                        <input type="email" name="seller_email" required value="{{ old('seller_email') }}" class="w-full px-3 py-2.5 bg-[#F8FAFC] border border-[#EEF2F6] rounded-lg focus:ring-2 focus:ring-[#159B78] outline-none @error('seller_email') border-red-500 @enderror">
                        @error('seller_email') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-[#182230] mb-1">Phone Number <span class="text-red-500">*</span></label>
                        <input type="tel" name="seller_phone" required value="{{ old('seller_phone') }}" class="w-full px-3 py-2.5 bg-[#F8FAFC] border border-[#EEF2F6] rounded-lg focus:ring-2 focus:ring-[#159B78] outline-none @error('seller_phone') border-red-500 @enderror">
                        @error('seller_phone') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-[#182230] mb-1">WhatsApp Number</label>
                        <input type="tel" name="seller_whatsapp" value="{{ old('seller_whatsapp') }}" class="w-full px-3 py-2.5 bg-[#F8FAFC] border border-[#EEF2F6] rounded-lg focus:ring-2 focus:ring-[#159B78] outline-none @error('seller_whatsapp') border-red-500 @enderror">
                        @error('seller_whatsapp') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            <!-- Property Information -->
            <div>
                <h2 class="text-lg font-bold text-[#142B45] mb-6 flex items-center gap-2">
                    <i data-lucide="home" class="w-5 h-5"></i> Property Information
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-[#182230] mb-1">Property Title <span class="text-red-500">*</span></label>
                        <input type="text" name="property_title" required value="{{ old('property_title') }}" class="w-full px-3 py-2.5 bg-[#F8FAFC] border border-[#EEF2F6] rounded-lg focus:ring-2 focus:ring-[#159B78] outline-none @error('property_title') border-red-500 @enderror">
                        @error('property_title') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-[#182230] mb-1">Category <span class="text-red-500">*</span></label>
                        <select name="category" required class="w-full px-3 py-2.5 bg-[#F8FAFC] border border-[#EEF2F6] rounded-lg focus:ring-2 focus:ring-[#159B78] outline-none @error('category') border-red-500 @enderror">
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
                        <label class="block text-sm font-medium text-[#182230] mb-1">Listing Purpose <span class="text-red-500">*</span></label>
                        <select name="purpose" required class="w-full px-3 py-2.5 bg-[#F8FAFC] border border-[#EEF2F6] rounded-lg focus:ring-2 focus:ring-[#159B78] outline-none @error('purpose') border-red-500 @enderror">
                            <option value="" @error('purpose') disabled @enderror>Select purpose</option>
                            <option value="sale" {{ old('purpose') === 'sale' ? 'selected' : '' }}>For Sale</option>
                            <option value="rent" {{ old('purpose') === 'rent' ? 'selected' : '' }}>For Rent</option>
                        </select>
                        @error('purpose') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-[#182230] mb-1">Asking Price (LKR) <span class="text-red-500">*</span></label>
                        <input type="number" name="price" required value="{{ old('price') }}" class="w-full px-3 py-2.5 bg-[#F8FAFC] border border-[#EEF2F6] rounded-lg focus:ring-2 focus:ring-[#159B78] outline-none @error('price') border-red-500 @enderror">
                        @error('price') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-[#182230] mb-1">Bedrooms</label>
                        <input type="number" name="bedrooms" value="{{ old('bedrooms') }}" class="w-full px-3 py-2.5 bg-[#F8FAFC] border border-[#EEF2F6] rounded-lg focus:ring-2 focus:ring-[#159B78] outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-[#182230] mb-1">Bathrooms</label>
                        <input type="number" name="bathrooms" value="{{ old('bathrooms') }}" class="w-full px-3 py-2.5 bg-[#F8FAFC] border border-[#EEF2F6] rounded-lg focus:ring-2 focus:ring-[#159B78] outline-none">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-[#182230] mb-1">Property Description <span class="text-red-500">*</span></label>
                        <textarea name="description" rows="4" required class="w-full px-3 py-2.5 bg-[#F8FAFC] border border-[#EEF2F6] rounded-lg focus:ring-2 focus:ring-[#159B78] outline-none @error('description') border-red-500 @enderror">{{ old('description') }}</textarea>
                        @error('description') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-[#182230] mb-1">Additional Features</label>
                        <input type="text" name="additional_features" value="{{ old('additional_features') }}" placeholder="e.g. Parking, Garden, Pool" class="w-full px-3 py-2.5 bg-[#F8FAFC] border border-[#EEF2F6] rounded-lg focus:ring-2 focus:ring-[#159B78] outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-[#182230] mb-1">Land Size (sq ft)</label>
                        <input type="number" step="0.01" name="land_size" value="{{ old('land_size') }}" class="w-full px-3 py-2.5 bg-[#F8FAFC] border border-[#EEF2F6] rounded-lg focus:ring-2 focus:ring-[#159B78] outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-[#182230] mb-1">Building Size (sq ft)</label>
                        <input type="number" step="0.01" name="building_size" value="{{ old('building_size') }}" class="w-full px-3 py-2.5 bg-[#F8FAFC] border border-[#EEF2F6] rounded-lg focus:ring-2 focus:ring-[#159B78] outline-none">
                    </div>
                </div>
            </div>

            <!-- Property Location -->
            <div>
                <h2 class="text-lg font-bold text-[#142B45] mb-6 flex items-center gap-2">
                    <i data-lucide="map-pin" class="w-5 h-5"></i> Property Location
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-[#182230] mb-1">Province</label>
                        <select name="province_id" id="province-select" class="w-full px-3 py-2.5 bg-[#F8FAFC] border border-[#EEF2F6] rounded-lg focus:ring-2 focus:ring-[#159B78] outline-none">
                            <option value="">Select province</option>
                            @foreach ($provinces as $province)
                                <option value="{{ $province->id }}" {{ old('province_id') == $province->id ? 'selected' : '' }}>{{ $province->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-[#182230] mb-1">District</label>
                        <select name="district_id" id="district-select" class="w-full px-3 py-2.5 bg-[#F8FAFC] border border-[#EEF2F6] rounded-lg focus:ring-2 focus:ring-[#159B78] outline-none">
                            <option value="">Select district</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-[#182230] mb-1">City/Town <span class="text-red-500">*</span></label>
                        <input type="text" name="city" required value="{{ old('city') }}" class="w-full px-3 py-2.5 bg-[#F8FAFC] border border-[#EEF2F6] rounded-lg focus:ring-2 focus:ring-[#159B78] outline-none @error('city') border-red-500 @enderror">
                        @error('city') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="md:col-span-3">
                        <label class="block text-sm font-medium text-[#182230] mb-1">Address</label>
                        <input type="text" name="address" value="{{ old('address') }}" placeholder="Street address, building name, etc." class="w-full px-3 py-2.5 bg-[#F8FAFC] border border-[#EEF2F6] rounded-lg focus:ring-2 focus:ring-[#159B78] outline-none">
                    </div>
                    <div class="md:col-span-3">
                        <label class="block text-sm font-medium text-[#182230] mb-1">Google Maps Location (optional)</label>
                        <input type="url" name="google_maps_location" value="{{ old('google_maps_location') }}" placeholder="https://maps.google.com/..." class="w-full px-3 py-2.5 bg-[#F8FAFC] border border-[#EEF2F6] rounded-lg focus:ring-2 focus:ring-[#159B78] outline-none">
                    </div>
                </div>
            </div>

            <!-- Property Images -->
            <div>
                <h2 class="text-lg font-bold text-[#142B45] mb-6 flex items-center gap-2">
                    <i data-lucide="image" class="w-5 h-5"></i> Property Images
                </h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-[#182230] mb-1">Main Property Image <span class="text-red-500">*</span></label>
                        <input type="file" name="main_image" required accept="image/jpeg,image/png,image/jpg,image/webp,image/*" class="w-full px-3 py-2.5 bg-[#F8FAFC] border border-[#EEF2F6] rounded-lg focus:ring-2 focus:ring-[#159B78] outline-none @error('main_image') border-red-500 @enderror">
                        @error('main_image') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-[#182230] mb-1">Additional Images</label>
                        <input type="file" name="additional_images[]" multiple accept="image/jpeg,image/png,image/jpg,image/webp,image/*" class="w-full px-3 py-2.5 bg-[#F8FAFC] border border-[#EEF2F6] rounded-lg focus:ring-2 focus:ring-[#159B78] outline-none @error('additional_images') border-red-500 @enderror">
                        @error('additional_images') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                        <p class="text-xs text-[#182230]/50 mt-1">Select multiple images. Max 5MB each.</p>
                    </div>
                </div>
            </div>

            <!-- Terms -->
            <div class="flex items-start gap-3">
                <input type="checkbox" name="terms" required class="mt-0.5 w-4 h-4 text-[#159B78] border-[#EEF2F6] rounded focus:ring-[#159B78]">
                <div class="text-sm text-[#182230]/80 leading-relaxed">
                    I agree to the <a href="#" class="text-[#159B78] hover:underline">terms and conditions</a> and confirm that the information provided is accurate.
                </div>
            </div>

            <div class="pt-4">
                <button type="submit" class="w-full bg-[#142B45] text-white py-4 rounded-xl font-semibold text-lg hover:bg-[#0e2034] transition shadow-lg">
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
                if ({{ old('district_id') }} == d.id) opt.selected = true;
                districtSelect.appendChild(opt);
            });
        }
    });
</script>
@endsection
