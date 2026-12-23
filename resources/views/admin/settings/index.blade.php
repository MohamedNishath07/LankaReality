@extends('admin.layout')

@section('title', 'Website Settings')

@section('content')
<div class="max-w-4xl">
    <h1 class="text-2xl font-bold text-[#142B45] mb-6">Website Settings</h1>

    <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf @method('PUT')

        @foreach($settings as $group => $items)
            <div class="bg-white rounded-2xl shadow-sm border border-[#EEF2F6] p-6">
                <h3 class="font-semibold text-[#142B45] mb-4 capitalize">{{ str_replace('_', ' ', $group) }}</h3>
                <div class="space-y-4">
                    @foreach($items as $setting)
                        <div>
                            <label class="block text-sm font-medium text-[#182230] mb-2">{{ $setting->label }}</label>
                            @if($setting->type === 'image')
                                @if($setting->value)
                                    <img src="{{ asset('storage/' . $setting->value) }}" class="w-32 h-16 object-contain mb-2 bg-[#F8FAFC] rounded-lg p-2">
                                @endif
                                <input type="file" name="{{ $setting->key }}" accept="image/*" class="w-full px-4 py-3 bg-[#F8FAFC] border border-[#EEF2F6] rounded-xl">
                            @elseif($setting->type === 'textarea')
                                <textarea name="{{ $setting->key }}" rows="3" class="w-full px-4 py-3 bg-[#F8FAFC] border border-[#EEF2F6] rounded-xl focus:ring-2 focus:ring-[#159B78] outline-none">{{ old($setting->key, $setting->value) }}</textarea>
                            @elseif($setting->type === 'color')
                                <input type="color" name="{{ $setting->key }}" value="{{ old($setting->key, $setting->value) }}" class="w-16 h-10 rounded-lg border border-[#EEF2F6]">
                            @else
                                <input type="text" name="{{ $setting->key }}" value="{{ old($setting->key, $setting->value) }}" class="w-full px-4 py-3 bg-[#F8FAFC] border border-[#EEF2F6] rounded-xl focus:ring-2 focus:ring-[#159B78] outline-none">
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach

        <button type="submit" class="bg-[#142B45] text-white px-6 py-3 rounded-xl font-semibold hover:bg-[#0e2034] transition">Save Settings</button>
    </form>
</div>
@endsection