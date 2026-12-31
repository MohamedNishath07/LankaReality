@extends('admin.layout')

@section('title', $property->title)

@section('content')
<div class="max-w-4xl">
    <div class="space-y-4 mb-6">
        <h1 class="text-2xl font-bold text-[#142B45]">{{ $property->title }}</h1>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.properties.edit', $property) }}" class="bg-[#142B45] text-white px-4 py-2 rounded-xl text-sm font-semibold hover:bg-[#0e2034] transition">Edit</a>
            <form method="POST" action="{{ route('admin.properties.publish', $property) }}" class="inline">@csrf<button class="bg-[#159B78] text-white px-4 py-2 rounded-xl text-sm font-semibold hover:bg-[#128a6a] transition">Publish</button></form>
            <form method="POST" action="{{ route('admin.properties.unpublish', $property) }}" class="inline">@csrf<button class="bg-gray-500 text-white px-4 py-2 rounded-xl text-sm font-semibold hover:bg-gray-600 transition">Unpublish</button></form>
            <form method="POST" action="{{ route('admin.properties.toggle-featured', $property) }}" class="inline">@csrf<button class="bg-yellow-500 text-white px-4 py-2 rounded-xl text-sm font-semibold hover:bg-yellow-600 transition">{{ $property->is_featured ? 'Unfeature' : 'Feature' }}</button></form>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-[#EEF2F6] p-6 space-y-4">
        @if($property->mainImage->first())
            <img src="{{ asset('storage/' . $property->mainImage->first()->image_path) }}" class="w-full h-64 object-cover rounded-xl">
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 text-sm">
            <div><span class="text-[#182230]/50">Reference:</span> <strong>{{ $property->reference_number }}</strong></div>
            <div><span class="text-[#182230]/50">Category:</span> <strong>{{ ucfirst($property->category) }}</strong></div>
            <div><span class="text-[#182230]/50">Type:</span> <strong>{{ ucfirst($property->purpose) }}</strong></div>
            <div><span class="text-[#182230]/50">Price:</span> <strong class="text-[#159B78]">LKR {{ number_format($property->price) }}</strong></div>
            <div><span class="text-[#182230]/50">Status:</span> <strong>{{ ucfirst($property->status) }}</strong></div>
            <div><span class="text-[#182230]/50">Location:</span> <strong>{{ $property->city }}, {{ $property->district?->name }}, {{ $property->province?->name }}</strong></div>
            @foreach(\App\Support\PropertyDetails::values($property) as $field => $value)
                <div><span class="text-[#182230]/50">{{ \App\Support\PropertyDetails::LABELS[$field] }}:</span> <strong>{{ $value }}</strong></div>
            @endforeach
        </div>

        <div>
            <h3 class="font-semibold text-[#142B45] mb-2">Description</h3>
            <p class="text-[#182230]/70 leading-relaxed">{{ $property->description }}</p>
        </div>

        @if($property->featuresList->count())
            <div>
                <h3 class="font-semibold text-[#142B45] mb-2">Features</h3>
                <div class="flex flex-wrap gap-2">
                    @foreach($property->featuresList as $f)
                        <span class="bg-[#EEF2F6] text-[#182230]/70 px-3 py-1 rounded-full text-xs">{{ $f->name }}</span>
                    @endforeach
                </div>
            </div>
        @endif

        @if($property->images->count())
            <div>
                <h3 class="font-semibold text-[#142B45] mb-2">Images</h3>
                <div class="flex flex-wrap gap-2">
                    @foreach($property->images->where('is_main', false) as $img)
                        <img src="{{ asset('storage/' . $img->image_path) }}" class="w-24 h-20 object-cover rounded-lg">
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>
@endsection