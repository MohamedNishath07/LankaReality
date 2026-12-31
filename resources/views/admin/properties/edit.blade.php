@extends('admin.layout')

@section('title', 'Edit Property')

@section('content')
<div class="max-w-4xl">
    <h1 class="text-2xl font-bold text-[#142B45] mb-6">Edit Property</h1>

    <form method="POST" action="{{ route('admin.properties.update', $property) }}" enctype="multipart/form-data" class="space-y-6">
        @csrf @method('PUT')

        @include('admin.properties._form', ['property' => $property, 'provinces' => $provinces, 'features' => $features, 'districts' => $districts])

        <div class="flex flex-wrap gap-3">
            <button type="submit" class="bg-[#142B45] text-white px-6 py-3 rounded-xl font-semibold hover:bg-[#0e2034] transition">Update Property</button>
            <a href="{{ route('admin.properties.index') }}" class="px-6 py-3 rounded-xl font-semibold border border-[#EEF2F6] hover:bg-[#F8FAFC] transition">Cancel</a>
        </div>
    </form>
    @foreach($property->images->where('is_main', false) as $img)
        <form id="delete-image-{{ $img->id }}" method="POST" action="{{ route('admin.property-images.destroy', $img) }}">
            @csrf @method('DELETE')
        </form>
    @endforeach
</div>
@endsection