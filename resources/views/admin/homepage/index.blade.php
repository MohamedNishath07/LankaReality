@extends('admin.layout')

@section('title', 'Homepage Management')

@section('content')
<div class="max-w-6xl">
    <h1 class="text-2xl font-bold text-[#142B45] mb-6">Homepage Management</h1>
    <p class="text-[#182230]/60 mb-6">Lower numbers appear first. Manage the slideshow in Website Settings.</p>

    <form method="POST" action="{{ route('admin.homepage.update') }}" enctype="multipart/form-data" class="space-y-8">
        @csrf @method('PUT')
        <label class="ad-jump">Jump to section
            <select data-admin-jump><option value="">Choose a section</option></select>
        </label>

        @foreach($sections as $section)
            <div class="bg-white rounded-2xl shadow-sm border border-[#EEF2F6] p-6">
                <div class="ad-section-head flex items-center justify-between mb-6">
                    <div>
                        <h3 class="font-semibold text-[#142B45] capitalize">{{ str_replace('_', ' ', $section->name) }}</h3>
                        <p class="text-xs text-[#182230]/50 mt-1">Section key: {{ $section->name }}</p>
                    </div>
                    <label class="flex items-center gap-2 text-sm">
                        <input type="hidden" name="sections[{{ $section->id }}][is_visible]" value="0">
                        <input type="checkbox" name="sections[{{ $section->id }}][is_visible]" value="1" @checked(old("sections.{$section->id}.is_visible", $section->is_visible)) class="text-[#159B78]">
                        Visible on homepage
                    </label>
                </div>

                <div class="ad-section-fields grid grid-cols-1 lg:grid-cols-2 gap-6">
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
                        <input type="file" name="section_image_{{ $section->id }}" accept="image/jpeg,image/png,image/webp" class="w-full px-4 py-3 bg-[#F8FAFC] border border-[#EEF2F6] rounded-xl focus:ring-2 focus:ring-[#159B78] outline-none">
                        <p class="text-xs text-[#182230]/50">JPG, PNG or WebP up to 5 MB.</p>
                        @if($section->image_path)
                            <p class="text-xs text-[#182230]/45">Current image will be replaced when you upload a new one.</p>
                        @endif
                        @include('admin.settings.fields', ['fields' => config('site_content.homepage.hero')])
                    </div>
                    @elseif(config("site_content.homepage.$section->name"))
                    <div class="space-y-4">
                        @include('admin.settings.fields', ['fields' => config("site_content.homepage.$section->name", [])])
                    </div>
                    @endif

                    <!-- Text Fields -->
                    <div class="space-y-5">
                        <div>
                            <label class="block text-sm font-medium text-[#182230] mb-2">Title</label>
                            <input type="text" name="sections[{{ $section->id }}][title]" value="{{ old('sections.' . $section->id . '.title', $section->title) }}" class="w-full px-4 py-3 bg-[#F8FAFC] border border-[#EEF2F6] rounded-xl focus:ring-2 focus:ring-[#159B78] outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-[#182230] mb-2">Description</label>
                            <textarea name="sections[{{ $section->id }}][description]" rows="4" class="w-full px-4 py-3 bg-[#F8FAFC] border border-[#EEF2F6] rounded-xl focus:ring-2 focus:ring-[#159B78] outline-none">{{ old('sections.' . $section->id . '.description', $section->description) }}</textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-[#182230] mb-2">Sort Order</label>
                            <input type="number" name="sections[{{ $section->id }}][sort_order]" value="{{ old('sections.' . $section->id . '.sort_order', $section->sort_order) }}" min="0" max="255" class="w-full px-4 py-3 bg-[#F8FAFC] border border-[#EEF2F6] rounded-xl focus:ring-2 focus:ring-[#159B78] outline-none">
                        </div>
                    </div>
                </div>
            </div>
        @endforeach

        <div class="sticky bottom-0 flex justify-end bg-white p-3 border rounded-xl">
            <button type="submit" class="bg-[#142B45] text-white px-8 py-3 rounded-xl font-semibold hover:bg-[#0e2034] transition">Save Homepage Changes</button>
        </div>
    </form>
</div>
@endsection
