@extends('admin.layout')
@section('title', 'Edit property request')
@section('content')
<div class="max-w-4xl">
    <h1 class="text-2xl font-bold mb-6">Edit property request {{ $propertyRequest->reference_number }}</h1>
    @php
        $groups = [
            'Seller' => [
                'seller_name' => ['Name', 'text', true],
                'seller_email' => ['Email', 'email', true],
                'seller_phone' => ['Phone', 'tel', true],
                'seller_whatsapp' => ['WhatsApp', 'tel'],
            ],
            'Property' => [
                'property_title' => ['Property title', 'text', true],
                'price' => ['Price (LKR)', 'number', true],
                'category' => ['Category', 'select', true],
                'purpose' => ['Purpose', 'select', true],
                'description' => ['Description', 'textarea', true],
                'province_id' => ['Province', 'select', true],
                'district_id' => ['District', 'select', true],
                'city' => ['City', 'text'],
                'address' => ['Address', 'text'],
                'bedrooms' => ['Bedrooms', 'number'],
                'bathrooms' => ['Bathrooms', 'number'],
                'land_size' => ['Land size', 'number'],
                'building_size' => ['Building size', 'number'],
                'admin_notes' => ['Admin notes', 'textarea'],
            ],
        ];
        $options = [
            'category' => ['land' => 'Land', 'house' => 'House', 'apartment' => 'Apartment', 'commercial' => 'Commercial', 'other' => 'Other'],
            'purpose' => ['sale' => 'Sale', 'rent' => 'Rent'],
            'province_id' => $provinces->pluck('name', 'id'),
            'district_id' => $provinces->firstWhere('id', old('province_id', $propertyRequest->province_id))?->districts->pluck('name', 'id') ?? [],
        ];
        $districtsByProvince = $provinces->mapWithKeys(fn ($province) => [$province->id => $province->districts->pluck('name', 'id')]);
        $control = 'block w-full mt-2 px-3 py-3 rounded-xl border border-[#EEF2F6] bg-[#F8FAFC]';
    @endphp
    <form action="{{ route('admin.property-requests.update', $propertyRequest) }}" method="POST" class="space-y-6">
        @csrf @method('PUT')
        @foreach($groups as $heading => $fields)
            <section class="bg-white rounded-2xl p-6 shadow-sm">
                <h2 class="mb-4 text-lg font-semibold">{{ $heading }}</h2>
                <div class="grid gap-4 sm:grid-cols-2">
                    @foreach($fields as $key => $field)
                        @php
                            [$label, $type] = $field;
                            $required = $field[2] ?? false;
                            $value = old($key, $propertyRequest->$key);
                        @endphp
                        <label class="text-sm font-medium {{ $type === 'textarea' ? 'sm:col-span-2' : '' }}">
                            {{ $label }} {{ $required ? '*' : '' }}
                            @if($type === 'select')
                                <select name="{{ $key }}" class="{{ $control }}" required>
                                    <option value="">Select {{ strtolower($label) }}</option>
                                    @foreach($options[$key] as $id => $text)
                                        <option value="{{ $id }}" @selected($id == $value)>{{ $text }}</option>
                                    @endforeach
                                </select>
                            @elseif($type === 'textarea')
                                <textarea name="{{ $key }}" class="{{ $control }}" rows="4" @required($required)>{{ $value }}</textarea>
                            @else
                                <input name="{{ $key }}" type="{{ $type }}" value="{{ $value }}" class="{{ $control }}" @required($required)
                                    @if($type === 'number') min="0" step="{{ str_ends_with($key, '_size') ? '0.01' : '1' }}" @endif>
                            @endif
                        </label>
                    @endforeach
                </div>
            </section>
        @endforeach
        <div class="flex flex-wrap gap-3">
            <button class="bg-[#142B45] text-white px-6 py-3 rounded-xl">Save changes</button>
            <a class="bg-white px-6 py-3 rounded-xl" href="{{ route('admin.property-requests.show', $propertyRequest) }}">Cancel</a>
        </div>
    </form>
</div>
<script>
    const districtsByProvince = @js($districtsByProvince);
    document.querySelector('[name="province_id"]').addEventListener('change', event => {
        const district = document.querySelector('[name="district_id"]');
        district.replaceChildren(new Option('Select district', ''));
        for (const [id, name] of Object.entries(districtsByProvince[event.target.value] || {})) {
            district.add(new Option(name, id));
        }
    });
</script>
@endsection
