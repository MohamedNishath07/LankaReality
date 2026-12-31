@extends('admin.layout')

@section('title', 'Property Request')

@section('content')
<div class="max-w-4xl">
    <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
        <h1 class="text-2xl font-bold text-[#142B45]">Property Request #{{ $propertyRequest->reference_number }}</h1>
        <span class="px-3 py-1 rounded-full text-sm font-semibold
            @if($propertyRequest->status === 'approved') bg-green-100 text-green-700
            @elseif($propertyRequest->status === 'pending') bg-yellow-100 text-yellow-700
            @else bg-red-100 text-red-700 @endif">
            {{ ucfirst($propertyRequest->status) }}
        </span>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        <div class="bg-white rounded-2xl shadow-sm border border-[#EEF2F6] p-6">
            <h3 class="font-semibold text-[#142B45] mb-3">Seller Information</h3>
            <div class="space-y-2 text-sm">
                <div><span class="text-[#182230]/50">Name:</span> <strong>{{ $propertyRequest->seller_name }}</strong></div>
                <div><span class="text-[#182230]/50">Email:</span> <strong>{{ $propertyRequest->seller_email }}</strong></div>
                <div><span class="text-[#182230]/50">Phone:</span> <strong>{{ $propertyRequest->seller_phone }}</strong></div>
                <div><span class="text-[#182230]/50">WhatsApp:</span> <strong>{{ $propertyRequest->seller_whatsapp ?? '-' }}</strong></div>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-[#EEF2F6] p-6">
            <h3 class="font-semibold text-[#142B45] mb-3">Property Information</h3>
            <div class="space-y-2 text-sm">
                <div><span class="text-[#182230]/50">Title:</span> <strong>{{ $propertyRequest->property_title }}</strong></div>
                <div><span class="text-[#182230]/50">Category:</span> <strong>{{ ucfirst($propertyRequest->category) }}</strong></div>
                <div><span class="text-[#182230]/50">Type:</span> <strong>{{ ucfirst($propertyRequest->purpose) }}</strong></div>
                <div><span class="text-[#182230]/50">Price:</span> <strong class="text-[#159B78]">LKR {{ number_format($propertyRequest->price) }}</strong></div>
                <div><span class="text-[#182230]/50">Location:</span> <strong>{{ $propertyRequest->city }}, {{ $propertyRequest->district?->name }}, {{ $propertyRequest->province?->name }}</strong></div>
                <div><span class="text-[#182230]/50">Bedrooms:</span> <strong>{{ $propertyRequest->bedrooms ?? '-' }}</strong></div>
                <div><span class="text-[#182230]/50">Bathrooms:</span> <strong>{{ $propertyRequest->bathrooms ?? '-' }}</strong></div>
                <div><span class="text-[#182230]/50">Land Size:</span> <strong>{{ $propertyRequest->land_size }} {{ $propertyRequest->land_size_unit }}</strong></div>
                <div><span class="text-[#182230]/50">Building Size:</span> <strong>{{ $propertyRequest->building_size }} {{ $propertyRequest->building_size_unit }}</strong></div>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-[#EEF2F6] p-6 mb-6">
        <h3 class="font-semibold text-[#142B45] mb-3">Description</h3>
        <p class="text-[#182230]/70 leading-relaxed">{{ $propertyRequest->description }}</p>
    </div>

    @if($propertyRequest->images->count())
        <div class="bg-white rounded-2xl shadow-sm border border-[#EEF2F6] p-6 mb-6">
            <h3 class="font-semibold text-[#142B45] mb-3">Images</h3>
            <div class="flex flex-wrap gap-2">
                @foreach($propertyRequest->images as $img)
                    <img src="{{ asset('storage/' . $img->image_path) }}" class="w-28 h-20 object-cover rounded-lg">
                @endforeach
            </div>
        </div>
    @endif

    @if($propertyRequest->admin_notes)
        <div class="bg-white rounded-2xl shadow-sm border border-[#EEF2F6] p-6 mb-6">
            <h3 class="font-semibold text-[#142B45] mb-3">Admin Notes</h3>
            <p class="text-[#182230]/70">{{ $propertyRequest->admin_notes }}</p>
        </div>
    @endif

    @if($propertyRequest->status === 'pending')
        <div class="bg-white rounded-2xl shadow-sm border border-[#EEF2F6] p-6">
            <h3 class="font-semibold text-[#142B45] mb-4">Actions</h3>
            <div class="flex flex-wrap gap-3">
                <form method="POST" action="{{ route('admin.property-requests.approve', $propertyRequest) }}">
                    @csrf
                    <input type="hidden" name="admin_notes" value="{{ $propertyRequest->admin_notes }}">
                    <button type="submit" class="bg-[#159B78] text-white px-6 py-3 rounded-xl font-semibold hover:bg-[#128a6a] transition" onclick="return confirm('Approve and publish this property?')">Approve & Publish</button>
                </form>
                <form method="POST" action="{{ route('admin.property-requests.reject', $propertyRequest) }}">
                    @csrf
                    <input type="hidden" name="admin_notes" value="{{ $propertyRequest->admin_notes }}">
                    <button type="submit" class="bg-red-500 text-white px-6 py-3 rounded-xl font-semibold hover:bg-red-600 transition" onclick="return confirm('Reject this request?')">Reject</button>
                </form>
                <a href="{{ route('admin.property-requests.edit', $propertyRequest) }}" class="bg-[#142B45] text-white px-6 py-3 rounded-xl font-semibold hover:bg-[#0e2034] transition">Edit First</a>
            </div>
        </div>
    @endif

    @if($propertyRequest->status === 'approved' && $propertyRequest->property_id)
        <div class="mt-4">
            <a href="{{ route('admin.properties.show', $propertyRequest->property_id) }}" class="text-[#159B78] hover:underline font-medium">View Published Property →</a>
        </div>
    @endif
</div>
@endsection