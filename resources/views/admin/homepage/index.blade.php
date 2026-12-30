@extends('admin.layout')

@section('title', 'Homepage Management')

@section('content')
<div class="max-w-6xl">
    <h1 class="text-2xl font-bold text-[#142B45] mb-6">Homepage Management</h1>
    <p class="text-[#182230]/60 mb-6">Configure every section shown on the public homepage. Changes take effect immediately.</p>

    <form method="POST" action="{{ route('admin.homepage.update') }}" enctype="multipart/form-data" class="space-y-8">
        @csrf @method('PUT')

        @foreach($sections as $section)
            <div class="bg-white rounded-2xl shadow-sm border border-[#EEF2F6] p-6">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h3 class="font-semibold text-[#142B45] capitalize">{{ str_replace('_', ' ', $section->name) }}</h3>
                        <p class="text-xs text-[#182230]/50 mt-1">Section key: {{ $section->name }}</p>
                    </div>
                    <label class="flex items-center gap-2 text-sm">
                        <input type="checkbox" name="sections[{{ $section->id }}][is_visible]" value="1" {{ $section->is_visible ? 'checked' : '' }} class="text-[#159B78]">
                        Visible on homepage
                    </label>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <!-- Image Upload (hero only) -->
                    @if($section->name === 'hero')
                    <div class="space-y-4">
                        <label class="block text-sm font-medium text-[#182230]">Section Image</label>
                        <div class="flex items-center gap-4 mb-2">
                            @if($section->image_path)
                                <img src="{{ asset('storage/' . $section->image_path) }}" class="w-48 h-32 object-cover rounded-xl border-2 border-[#EEF2F6]" alt="{{ $section->title }}">
                            @else
                                <div class="w-48 h-32 bg-[#F8FAFC] rounded-xl flex items-center justify-center text-[#182230]/40 text-xs font-medium border border-dashed">No image</div>
                            @endif
                        </div>
                        <input type="file" name="section_image_{{ $section->id }}" accept="image/*" class="w-full px-4 py-3 bg-[#F8FAFC] border border-[#EEF2F6] rounded-xl focus:ring-2 focus:ring-[#159B78] outline-none">
                        @if($section->image_path)
                            <p class="text-xs text-[#182230]/45">Current image will be replaced when you upload a new one.</p>
                        @endif
                    </div>
                    @else
                    <div></div>
                    @endif

                    <!-- Text Fields -->
                    <div class="space-y-5">
                        <div>
                            <label class="block text-sm font-medium text-[#182230] mb-2">Title</label>
                            <input type="text" name="sections[{{ $section->id }}][title]" value="{{ old('sections.' . $section->id . '.title', $section->title) }}" class="w-full px-4 py-3 bg-[#F8FAFC] border border-[#EEF2F6] rounded-xl focus:ring-2 focus:ring-[#159B78] outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-[#182230] mb-2">Subtitle</label>
                            <input type="text" name="sections[{{ $section->id }}][subtitle]" value="{{ old('sections.' . $section->id . '.subtitle', $section->subtitle) }}" class="w-full px-4 py-3 bg-[#F8FAFC] border border-[#EEF2F6] rounded-xl focus:ring-2 focus:ring-[#159B78] outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-[#182230] mb-2">Content</label>
                            <textarea name="sections[{{ $section->id }}][content]" rows="4" class="w-full px-4 py-3 bg-[#F8FAFC] border border-[#EEF2F6] rounded-xl focus:ring-2 focus:ring-[#159B78] outline-none">{{ old('sections.' . $section->id . '.content', $section->content) }}</textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-[#182230] mb-2">Sort Order</label>
                            <input type="number" name="sections[{{ $section->id }}][sort_order]" value="{{ old('sections.' . $section->id . '.sort_order', $section->sort_order) }}" min="0" class="w-full px-4 py-3 bg-[#F8FAFC] border border-[#EEF2F6] rounded-xl focus:ring-2 focus:ring-[#159B78] outline-none">
                        </div>
                    </div>
                </div>
            </div>
        @endforeach

        <div class="flex justify-end">
            <button type="submit" class="bg-[#142B45] text-white px-8 py-3 rounded-xl font-semibold hover:bg-[#0e2034] transition">Save Homepage Changes</button>
        </div>
    </form>
</div>
@endsection