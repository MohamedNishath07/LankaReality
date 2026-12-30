<div class="bg-white rounded-2xl shadow-sm border border-[#EEF2F6] p-6 space-y-5">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-[#182230] mb-2">Title *</label>
            <input type="text" name="title" value="{{ old('title', $property->title ?? '') }}" required class="w-full px-4 py-3 bg-[#F8FAFC] border border-[#EEF2F6] rounded-xl focus:ring-2 focus:ring-[#159B78] outline-none">
            @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-[#182230] mb-2">Category *</label>
            <select name="category" id="property-category" required class="w-full px-4 py-3 bg-[#F8FAFC] border border-[#EEF2F6] rounded-xl focus:ring-2 focus:ring-[#159B78] outline-none">
                @foreach(['land'=>'Land','house'=>'House','apartment'=>'Apartment','commercial'=>'Commercial','other'=>'Other'] as $v=>$l)
                    <option value="{{ $v }}" {{ old('category', $property->category ?? '') === $v ? 'selected' : '' }}>{{ $l }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-[#182230] mb-2">Listing Type *</label>
            <select name="listing_type" required class="w-full px-4 py-3 bg-[#F8FAFC] border border-[#EEF2F6] rounded-xl focus:ring-2 focus:ring-[#159B78] outline-none">
                <option value="sale" {{ old('listing_type', $property->purpose ?? '') === 'sale' ? 'selected' : '' }}>For Sale</option>
                <option value="rent" {{ old('listing_type', $property->purpose ?? '') === 'rent' ? 'selected' : '' }}>For Rent</option>
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-[#182230] mb-2">Price (LKR) *</label>
            <input type="number" name="price" value="{{ old('price', $property->price ?? '') }}" required min="0" step="0.01" class="w-full px-4 py-3 bg-[#F8FAFC] border border-[#EEF2F6] rounded-xl focus:ring-2 focus:ring-[#159B78] outline-none">
        </div>

        <div>
            <label class="block text-sm font-medium text-[#182230] mb-2">Status *</label>
            <select name="status" required class="w-full px-4 py-3 bg-[#F8FAFC] border border-[#EEF2F6] rounded-xl focus:ring-2 focus:ring-[#159B78] outline-none">
                @foreach(['draft','published','sold','rented','reserved'] as $s)
                    <option value="{{ $s }}" {{ old('status', $property->status ?? 'draft') === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-[#182230] mb-2">Province *</label>
            <select name="province_id" id="province_id" required class="w-full px-4 py-3 bg-[#F8FAFC] border border-[#EEF2F6] rounded-xl focus:ring-2 focus:ring-[#159B78] outline-none">
                <option value="">Select Province</option>
                @foreach($provinces as $province)
                    <option value="{{ $province->id }}" {{ old('province_id', $property->province_id ?? '') == $province->id ? 'selected' : '' }}>{{ $province->name }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-[#182230] mb-2">District *</label>
            <select name="district_id" id="district_id" required class="w-full px-4 py-3 bg-[#F8FAFC] border border-[#EEF2F6] rounded-xl focus:ring-2 focus:ring-[#159B78] outline-none">
                <option value="">Select District</option>
                @foreach(($districts ?? []) as $district)
                    <option value="{{ $district->id }}" {{ old('district_id', $property->district_id ?? '') == $district->id ? 'selected' : '' }}>{{ $district->name }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-[#182230] mb-2">City / Town</label>
            <input type="text" name="city" value="{{ old('city', $property->city ?? '') }}" class="w-full px-4 py-3 bg-[#F8FAFC] border border-[#EEF2F6] rounded-xl focus:ring-2 focus:ring-[#159B78] outline-none">
        </div>

        <div>
            <label class="block text-sm font-medium text-[#182230] mb-2">Address</label>
            <input type="text" name="address" value="{{ old('address', $property->address ?? '') }}" class="w-full px-4 py-3 bg-[#F8FAFC] border border-[#EEF2F6] rounded-xl focus:ring-2 focus:ring-[#159B78] outline-none">
        </div>

        <div data-residential-field class="{{ in_array(old('category', $property->category ?? ''), ['house', 'apartment'], true) ? '' : 'hidden' }}">
            <label class="block text-sm font-medium text-[#182230] mb-2">Bedrooms</label>
            <input type="number" name="bedrooms" value="{{ old('bedrooms', $property->bedrooms ?? '') }}" min="0" class="w-full px-4 py-3 bg-[#F8FAFC] border border-[#EEF2F6] rounded-xl focus:ring-2 focus:ring-[#159B78] outline-none">
        </div>

        <div data-residential-field class="{{ in_array(old('category', $property->category ?? ''), ['house', 'apartment'], true) ? '' : 'hidden' }}">
            <label class="block text-sm font-medium text-[#182230] mb-2">Bathrooms</label>
            <input type="number" name="bathrooms" value="{{ old('bathrooms', $property->bathrooms ?? '') }}" min="0" class="w-full px-4 py-3 bg-[#F8FAFC] border border-[#EEF2F6] rounded-xl focus:ring-2 focus:ring-[#159B78] outline-none">
        </div>

        <div data-land-size-field class="{{ old('category', $property->category ?? '') === 'commercial' ? 'hidden' : '' }}">
            <label class="block text-sm font-medium text-[#182230] mb-2">Land Size</label>
            <div class="flex gap-2">
                <input type="number" name="land_size" value="{{ old('land_size', $property->land_size ?? '') }}" min="0" step="0.01" class="flex-1 px-4 py-3 bg-[#F8FAFC] border border-[#EEF2F6] rounded-xl focus:ring-2 focus:ring-[#159B78] outline-none">
                <select name="land_size_unit" class="px-4 py-3 bg-[#F8FAFC] border border-[#EEF2F6] rounded-xl focus:ring-2 focus:ring-[#159B78] outline-none">
                    @foreach(['perches','acres','sqft','sqm'] as $u)
                        <option value="{{ $u }}" {{ old('land_size_unit', $property->land_size_unit ?? 'perches') === $u ? 'selected' : '' }}>{{ $u }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div data-building-size-field class="{{ in_array(old('category', $property->category ?? ''), ['house', 'apartment', 'commercial'], true) ? '' : 'hidden' }}">
            <label class="block text-sm font-medium text-[#182230] mb-2">Building Size</label>
            <div class="flex gap-2">
                <input type="number" name="building_size" value="{{ old('building_size', $property->building_size ?? '') }}" min="0" step="0.01" class="flex-1 px-4 py-3 bg-[#F8FAFC] border border-[#EEF2F6] rounded-xl focus:ring-2 focus:ring-[#159B78] outline-none">
                <select name="building_size_unit" class="px-4 py-3 bg-[#F8FAFC] border border-[#EEF2F6] rounded-xl focus:ring-2 focus:ring-[#159B78] outline-none">
                    @foreach(['sqft','sqm'] as $u)
                        <option value="{{ $u }}" {{ old('building_size_unit', $property->building_size_unit ?? 'sqft') === $u ? 'selected' : '' }}>{{ $u }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-[#182230] mb-2">Description *</label>
            <textarea name="description" rows="5" required class="w-full px-4 py-3 bg-[#F8FAFC] border border-[#EEF2F6] rounded-xl focus:ring-2 focus:ring-[#159B78] outline-none">{{ old('description', $property->description ?? '') }}</textarea>
        </div>

        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-[#182230] mb-2">Features</label>
            <div class="grid grid-cols-2 md:grid-cols-3 gap-2">
                @foreach($features as $feature)
                    <label class="flex items-center gap-2 text-sm">
                        <input type="checkbox" name="features[]" value="{{ $feature->id }}" {{ in_array($feature->id, old('features', isset($property) ? $property->featuresList->pluck('id')->toArray() : [])) ? 'checked' : '' }} class="text-[#159B78]">
                        {{ $feature->name }}
                    </label>
                @endforeach
            </div>
        </div>

        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-[#182230] mb-2">Main Image</label>
            @if(isset($property) && $property->mainImage->first())
                <img src="{{ asset('storage/' . $property->mainImage->first()->image_path) }}" class="w-32 h-24 object-cover rounded-lg mb-2">
            @endif
            <input type="file" name="main_image" accept="image/*" class="w-full px-4 py-3 bg-[#F8FAFC] border border-[#EEF2F6] rounded-xl">
            @error('main_image') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-[#182230] mb-2">Additional Images</label>
            <input type="file" name="images[]" accept="image/*" multiple class="w-full px-4 py-3 bg-[#F8FAFC] border border-[#EEF2F6] rounded-xl">
            @if(isset($property) && $property->images->count())
                <div class="flex flex-wrap gap-2 mt-3">
                    @foreach($property->images->where('is_main', false) as $img)
                        <div class="relative">
                            <img src="{{ asset('storage/' . $img->image_path) }}" class="w-20 h-16 object-cover rounded-lg">
                            <form method="POST" action="{{ route('admin.property-images.destroy', $img) }}" class="absolute -top-1 -right-1">
                                @csrf @method('DELETE')
                                <button type="submit" class="bg-red-500 text-white rounded-full w-5 h-5 text-xs flex items-center justify-center">&times;</button>
                            </form>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="md:col-span-2">
            <label class="flex items-center gap-2 text-sm font-medium text-[#182230]">
                <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $property->is_featured ?? false) ? 'checked' : '' }} class="text-[#159B78]">
                Featured Property
            </label>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const categorySelect = document.getElementById('property-category');
    const residentialFields = document.querySelectorAll('[data-residential-field]');
    const landSizeField = document.querySelector('[data-land-size-field]');
    const buildingSizeField = document.querySelector('[data-building-size-field]');
    if (categorySelect) {
        const updateCategoryFields = function() {
            const category = categorySelect.value;
            const showResidentialFields = ['house', 'apartment'].includes(category);
            residentialFields.forEach(field => {
                field.classList.toggle('hidden', !showResidentialFields);
                if (!showResidentialFields) {
                    field.querySelector('input').value = '';
                }
            });

            const showBuildingSize = ['house', 'apartment', 'commercial'].includes(category);
            buildingSizeField.classList.toggle('hidden', !showBuildingSize);
            if (!showBuildingSize) {
                buildingSizeField.querySelector('input[name="building_size"]').value = '';
            }

            const showLandSize = category !== 'commercial';
            landSizeField.classList.toggle('hidden', !showLandSize);
            if (!showLandSize) {
                landSizeField.querySelector('input[name="land_size"]').value = '';
            }
        };

        categorySelect.addEventListener('change', updateCategoryFields);
        updateCategoryFields();
    }

    const provinceSelect = document.getElementById('province_id');
    const districtSelect = document.getElementById('district_id');
    if (provinceSelect && districtSelect) {
        provinceSelect.addEventListener('change', function() {
            const provinceId = this.value;
            districtSelect.innerHTML = '<option value="">Select District</option>';
            if (!provinceId) return;
            fetch('/api/districts/' + provinceId)
                .then(r => r.json())
                .then(data => {
                    data.forEach(d => {
                        const opt = document.createElement('option');
                        opt.value = d.id;
                        opt.textContent = d.name;
                        districtSelect.appendChild(opt);
                    });
                });
        });
    }
});
</script>
