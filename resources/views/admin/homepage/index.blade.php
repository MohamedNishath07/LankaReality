@extends('admin.layout')

@section('title', 'Homepage Management')

@section('content')
<div class="max-w-4xl">
    <h1 class="text-2xl font-bold text-[#142B45] mb-6">Homepage Management</h1>

    <form method="POST" action="{{ route('admin.homepage.update') }}" class="space-y-6">
        @csrf @method('PUT')

        @foreach($sections as $section)
            <div class="bg-white rounded-2xl shadow-sm border border-[#EEF2F6] p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-semibold text-[#142B45] capitalize">{{ str_replace('_', ' ', $section->section_key) }}</h3>
                    <label class="flex items-center gap-2 text-sm">
                        <input type="checkbox" name="sections[{{ $section->id }}][is_visible]" value="1" {{ $section->is_visible ? 'checked' : '' }} class="text-[#159B78]">
                        Visible
                    </label>
                </div>

                <input type="hidden" name="sections[{{ $section->id }}][title]" value="{{ $section->title }}">
                <input type="hidden" name="sections[{{ $section->id }}][subtitle]" value="{{ $section->subtitle }}">
                <input type="hidden" name="sections[{{ $section->id }}][content]" value="{{ $section->content }}">

                <div class="space-y-3">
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
                        <textarea name="sections[{{ $section->id }}][content]" rows="3" class="w-full px-4 py-3 bg-[#F8FAFC] border border-[#EEF2F6] rounded-xl focus:ring-2 focus:ring-[#159B78] outline-none">{{ old('sections.' . $section->id . '.content', $section->content) }}</textarea>
                    </div>
                </div>
            </div>
        @endforeach

        <button type="submit" class="bg-[#142B45] text-white px-6 py-3 rounded-xl font-semibold hover:bg-[#0e2034] transition">Save Homepage</button>
    </form>
</div>
@endsection