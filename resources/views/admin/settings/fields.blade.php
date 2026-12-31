@foreach($fields as $key => $field)
    @php
        [$label, $default] = $field;
        $type = $field[2] ?? 'text';
        $value = $siteSettings[$key] ?? $default;
        $control = 'block mt-2 w-full border border-[#EEF2F6] rounded-xl bg-[#F8FAFC] px-4 py-3 text-sm';
        $previewClass = $key === 'about_image'
            ? 'my-2 block w-full max-w-sm h-24 rounded-lg object-cover object-center'
            : 'my-2 block h-24 max-w-full object-contain';
    @endphp
    <div class="min-w-0">
        <label for="content-{{ $key }}" class="text-sm font-medium text-[#182230]">{{ $label }}</label>
        @if($type === 'image')
            @if($value)
                <img src="{{ asset('storage/'.$value) }}" class="{{ $previewClass }}" alt="{{ $label }}">
                <label class="text-sm"><input type="checkbox" name="remove_{{ $key }}" value="1"> Remove current image</label>
            @endif
            <input id="content-{{ $key }}" class="{{ $control }}" type="file" accept="image/jpeg,image/png,image/webp" name="{{ $key }}">
            <p class="mt-1 text-xs text-gray-600">JPG, PNG or WebP up to 5 MB</p>
        @elseif($key === 'offers_subheading')
            <textarea id="content-{{ $key }}" name="{{ $key }}" class="{{ $control }}" rows="2" maxlength="255">{{ old($key, $value) }}</textarea>
        @elseif($type === 'textarea')
            <textarea id="content-{{ $key }}" name="{{ $key }}" class="{{ $control }}" rows="4" maxlength="5000">{{ old($key, $value) }}</textarea>
        @else
            <input id="content-{{ $key }}" name="{{ $key }}" class="{{ $control }}" value="{{ old($key, $value) }}"
                @if($type === 'number') type="number" min="1" max="24" required
                @elseif($type === 'url') type="text" placeholder="/properties or https://example.com" maxlength="2048" required
                @else type="text" maxlength="{{ $type === 'label' ? 30 : 255 }}" @endif>
        @endif
    </div>
@endforeach
