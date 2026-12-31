@props(['record' => null])
@php
    $categories = \App\Support\PropertyDetails::FIELDS;
    $selected = old('category', $record?->category);
    $visible = is_string($selected) ? ($categories[$selected] ?? []) : [];
    $control = 'w-full px-3 py-3 bg-[#F8FAFC] border border-[#EEF2F6] rounded-xl focus:ring-2 focus:ring-[#159B78] outline-none';
@endphp
@foreach(\App\Support\PropertyDetails::LABELS as $field => $label)
    @php
        $units = \App\Support\PropertyDetails::UNITS[$field] ?? [];
        $active = in_array($field, $visible, true);
    @endphp
    <div data-property-detail="{{ $field }}" @if(!$active) hidden @endif>
        <label for="detail-{{ $field }}" class="block text-sm font-medium text-[#182230] mb-2">{{ $label }}</label>
        <div class="flex gap-2">
            <input id="detail-{{ $field }}" type="number" name="{{ $field }}" class="{{ $control }} flex-1"
                   min="0" max="{{ $units ? '99999999.99' : '255' }}" step="{{ $units ? '0.01' : '1' }}"
                   value="{{ old($field, $record?->$field) }}" @disabled(!$active)>
            @if($units)
                <select name="{{ $field }}_unit" aria-label="{{ $label }} unit" class="shrink-0 rounded-xl border border-[#EEF2F6] bg-[#F8FAFC] px-2" @disabled(!$active)>
                    @foreach($units as $unit => $text)
                        <option value="{{ $unit }}" @selected(old($field.'_unit', 'sqft') === $unit)>{{ $text }}</option>
                    @endforeach
                </select>
            @endif
        </div>
        @error($field)<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        @error($field.'_unit')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>
@endforeach
<script>
    (() => {
        const form = document.currentScript.closest('form');
        const category = form.elements.namedItem('category');
        const fields = @js($categories);
        const details = form.querySelectorAll('[data-property-detail]');
        const features = form.elements.namedItem('additional_features');
        const examples = {
            land: 'Road access, water supply, boundary wall',
            house: 'Garden, garage, solar power',
            apartment: 'Lift, balcony, reserved parking',
            commercial: 'Loading bay, parking, three-phase power',
            other: 'Parking, utilities, access'
        };

        function updateDetails() {
            const active = fields[category.value] || [];
            details.forEach(group => {
                group.hidden = !active.includes(group.dataset.propertyDetail);
                group.querySelectorAll('input, select').forEach(input => input.disabled = group.hidden);
            });
            if (features) features.placeholder = 'e.g. ' + (examples[category.value] || examples.other);
        }

        category.addEventListener('change', updateDetails);
        window.addEventListener('pageshow', updateDetails);
        form.addEventListener('reset', () => requestAnimationFrame(updateDetails));
        updateDetails();
    })();
</script>
