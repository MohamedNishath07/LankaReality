@extends('admin.layout')

@section('title', 'Edit Advertisement')

@section('content')
<div class="max-w-2xl">
    <h1 class="text-2xl font-bold text-[#142B45] mb-6">Edit Advertisement</h1>

    <form method="POST" action="{{ route('admin.advertisements.update', $advertisement) }}" enctype="multipart/form-data" class="bg-white rounded-2xl shadow-sm border border-[#EEF2F6] p-6 space-y-5">
        @csrf @method('PUT')

        <div>
            <label class="block text-sm font-medium text-[#182230] mb-2">Title *</label>
            <input type="text" name="title" value="{{ old('title', $advertisement->title) }}" required class="w-full px-4 py-3 bg-[#F8FAFC] border border-[#EEF2F6] rounded-xl focus:ring-2 focus:ring-[#159B78] outline-none">
        </div>

        <div>
            <label class="block text-sm font-medium text-[#182230] mb-2">Description</label>
            <textarea name="description" rows="3" class="w-full px-4 py-3 bg-[#F8FAFC] border border-[#EEF2F6] rounded-xl focus:ring-2 focus:ring-[#159B78] outline-none">{{ old('description', $advertisement->description) }}</textarea>
        </div>

        <div>
            <label class="block text-sm font-medium text-[#182230] mb-2">Button Text</label>
            <input type="text" name="button_text" value="{{ old('button_text', $advertisement->button_text) }}" class="w-full px-4 py-3 bg-[#F8FAFC] border border-[#EEF2F6] rounded-xl focus:ring-2 focus:ring-[#159B78] outline-none">
        </div>

        <div>
            <label class="block text-sm font-medium text-[#182230] mb-2">Link</label>
            <input type="url" name="link" value="{{ old('link', $advertisement->link) }}" class="w-full px-4 py-3 bg-[#F8FAFC] border border-[#EEF2F6] rounded-xl focus:ring-2 focus:ring-[#159B78] outline-none">
        </div>

        <div>
            <label class="block text-sm font-medium text-[#182230] mb-2">Image</label>
            @if($advertisement->image_path)
                <img src="{{ asset('storage/' . $advertisement->image_path) }}" class="w-full h-32 object-cover rounded-lg mb-2">
            @endif
            <input type="file" name="image" accept="image/*" class="w-full px-4 py-3 bg-[#F8FAFC] border border-[#EEF2F6] rounded-xl">
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-[#182230] mb-2">Sort Order</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $advertisement->sort_order) }}" class="w-full px-4 py-3 bg-[#F8FAFC] border border-[#EEF2F6] rounded-xl focus:ring-2 focus:ring-[#159B78] outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-[#182230] mb-2">Duration (seconds)</label>
                <input type="number" name="duration" value="{{ old('duration', $advertisement->duration) }}" min="1" class="w-full px-4 py-3 bg-[#F8FAFC] border border-[#EEF2F6] rounded-xl focus:ring-2 focus:ring-[#159B78] outline-none">
            </div>
        </div>

        <label class="flex items-center gap-2 text-sm font-medium text-[#182230]">
            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $advertisement->is_active) ? 'checked' : '' }} class="text-[#159B78]">
            Active
        </label>

        <div class="flex gap-3">
            <button type="submit" class="bg-[#142B45] text-white px-6 py-3 rounded-xl font-semibold hover:bg-[#0e2034] transition">Update</button>
            <a href="{{ route('admin.advertisements.index') }}" class="px-6 py-3 rounded-xl font-semibold border border-[#EEF2F6] hover:bg-[#F8FAFC] transition">Cancel</a>
        </div>
    </form>
</div>
@endsection