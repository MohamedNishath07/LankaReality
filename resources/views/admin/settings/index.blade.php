@extends('admin.layout')

@section('title', 'Website Settings')

@section('content')
<div class="max-w-4xl">
    <h1 class="text-2xl font-bold text-[#142B45] mb-6">Website Settings</h1>

    @php
        $colorPalette = [
            ['name' => 'Navy', 'value' => '#142B45'],
            ['name' => 'Teal', 'value' => '#159B78'],
            ['name' => 'Slate', 'value' => '#334155'],
            ['name' => 'Blue', 'value' => '#2563EB'],
            ['name' => 'Indigo', 'value' => '#4F46E5'],
            ['name' => 'Violet', 'value' => '#7C3AED'],
            ['name' => 'Rose', 'value' => '#E11D48'],
            ['name' => 'Orange', 'value' => '#EA580C'],
            ['name' => 'Amber', 'value' => '#D97706'],
            ['name' => 'Green', 'value' => '#16A34A'],
            ['name' => 'Charcoal', 'value' => '#111827'],
            ['name' => 'White', 'value' => '#FFFFFF'],
        ];
    @endphp

    <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf @method('PUT')
        <label class="ad-jump">Jump to section
            <select data-admin-jump><option value="">Choose a section</option></select>
        </label>

        @include('admin.settings.slideshow')
        @include('admin.settings.groups', ['editor' => 'website'])
        @foreach($settings as $group => $items)
            <div class="bg-white rounded-2xl shadow-sm border border-[#EEF2F6] p-6">
                <h3 class="font-semibold text-[#142B45] mb-4 capitalize">{{ str_replace('_', ' ', $group) }}</h3>
                <div class="space-y-4">
                    @foreach($items as $setting)
                        @php
                            $settingLabel = $setting->label ?? ucwords(str_replace('_', ' ', $setting->key));
                            $isColorSetting = ($setting->type ?? null) === 'color' || $group === 'colors';
                        @endphp
                        <div>
                            <label class="block text-sm font-medium text-[#182230] mb-2">{{ $settingLabel }}</label>
                            @if($setting->type === 'image')
                                @if($setting->value)
                                    <img src="{{ asset('storage/' . $setting->value) }}" class="w-32 h-16 object-contain mb-2 bg-[#F8FAFC] rounded-lg p-2">
                                @endif
                                <input type="file" name="{{ $setting->key }}" accept="image/*" class="w-full px-4 py-3 bg-[#F8FAFC] border border-[#EEF2F6] rounded-xl">
                            @elseif($setting->type === 'textarea')
                                <textarea name="{{ $setting->key }}" rows="3" class="w-full px-4 py-3 bg-[#F8FAFC] border border-[#EEF2F6] rounded-xl focus:ring-2 focus:ring-[#159B78] outline-none">{{ old($setting->key, $setting->value) }}</textarea>
                            @elseif($isColorSetting)
                                @php($colorValue = old($setting->key, $setting->value ?: '#142B45'))
                                <div data-color-picker class="rounded-xl border border-[#EEF2F6] bg-[#F8FAFC] p-4">
                                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
                                        <div class="flex min-w-0 items-center gap-3">
                                            <span data-color-preview class="h-12 w-12 flex-shrink-0 rounded-xl border border-black/10"></span>
                                            <div>
                                                <span class="text-xs font-medium uppercase tracking-wide text-[#182230]/50">Selected color</span>
                                                <p data-color-value class="font-mono text-sm font-semibold text-[#142B45]">{{ strtoupper($colorValue) }}</p>
                                            </div>
                                        </div>
                                        <label for="setting-color-{{ $setting->key }}" class="inline-flex cursor-pointer items-center gap-2 rounded-lg border border-[#EEF2F6] bg-white px-3 py-2 text-sm font-medium text-[#142B45] transition hover:bg-[#EEF2F6] focus-within:ring-2 focus-within:ring-[#159B78] focus-within:ring-offset-2 sm:ml-auto">
                                            <span class="h-5 w-5 rounded border border-black/10" style="background-color: {{ $colorValue }}"></span>
                                            Custom color
                                            <input id="setting-color-{{ $setting->key }}" data-color-input type="color" name="{{ $setting->key }}" value="{{ $colorValue }}" class="sr-only">
                                        </label>
                                    </div>

                                    <div class="mt-4">
                                        <p class="mb-3 text-xs font-medium uppercase tracking-wide text-[#182230]/50">Choose a preset</p>
                                        <div role="group" aria-label="{{ $setting->label }} color presets" class="flex flex-wrap gap-3">
                                            @foreach($colorPalette as $swatch)
                                                <button type="button" data-color-swatch="{{ $swatch['value'] }}" aria-pressed="{{ strtolower($colorValue) === strtolower($swatch['value']) ? 'true' : 'false' }}"
                                                    aria-label="{{ $swatch['name'] }} ({{ $swatch['value'] }})" title="{{ $swatch['name'] }} - {{ $swatch['value'] }}"
                                                    class="color-palette-swatch h-8 w-8 rounded-full border border-black/10 transition hover:scale-110 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#159B78]"
                                                    style="background-color: {{ $swatch['value'] }}"></button>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            @else
                                <input type="text" name="{{ $setting->key }}" value="{{ old($setting->key, $setting->value) }}" class="w-full px-4 py-3 bg-[#F8FAFC] border border-[#EEF2F6] rounded-xl focus:ring-2 focus:ring-[#159B78] outline-none">
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach

        <div class="sticky bottom-0 bg-white p-3 border rounded-xl">
        <button type="submit" class="ml-auto block bg-[#142B45] text-white px-6 py-3 rounded-xl font-semibold hover:bg-[#0e2034] transition">Save Changes</button>
        </div>
    </form>

    <script>
        document.querySelectorAll('[data-color-picker]').forEach((picker) => {
            const input = picker.querySelector('[data-color-input]');
            const preview = picker.querySelector('[data-color-preview]');
            const value = picker.querySelector('[data-color-value]');
            const swatches = picker.querySelectorAll('[data-color-swatch]');

            const updateColor = () => {
                const color = input.value.toUpperCase();
                preview.style.backgroundColor = color;
                value.textContent = color;
                swatches.forEach((swatch) => {
                    swatch.setAttribute('aria-pressed', String(swatch.dataset.colorSwatch.toUpperCase() === color));
                });
            };

            input.addEventListener('input', updateColor);
            input.addEventListener('change', updateColor);
            swatches.forEach((swatch) => {
                swatch.addEventListener('click', () => {
                    input.value = swatch.dataset.colorSwatch;
                    updateColor();
                });
            });

            updateColor();
        });
    </script>
</div>
@endsection
