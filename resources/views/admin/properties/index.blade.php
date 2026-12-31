@extends('admin.layout')

@section('title', 'Properties')

@section('content')
<x-admin-page-header title="Properties">
    <a href="{{ route('admin.properties.create') }}" class="bg-[#142B45] text-white px-5 py-2.5 rounded-xl font-semibold hover:bg-[#0e2034] transition text-center">+ Add Property</a>
</x-admin-page-header>

<x-admin-card class="mb-6">
    <form method="GET" class="p-4 grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-3">
        <input type="text" name="search" aria-label="Search" value="{{ request('search') }}" placeholder="Search title..." class="px-4 py-2.5 bg-[#F8FAFC] border border-[#EEF2F6] rounded-xl focus:ring-2 focus:ring-[#159B78] outline-none">
        <select name="status" aria-label="Status" class="px-4 py-2.5 bg-[#F8FAFC] border border-[#EEF2F6] rounded-xl focus:ring-2 focus:ring-[#159B78] outline-none">
            <option value="">All Status</option>
            @foreach(['draft','published','sold','rented','reserved'] as $s)
                <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
            @endforeach
        </select>
        <select name="category" aria-label="Category" class="px-4 py-2.5 bg-[#F8FAFC] border border-[#EEF2F6] rounded-xl focus:ring-2 focus:ring-[#159B78] outline-none">
            <option value="">All Categories</option>
            @foreach(['land','house','apartment','commercial','other'] as $c)
                <option value="{{ $c }}" {{ request('category') === $c ? 'selected' : '' }}>{{ ucfirst($c) }}</option>
            @endforeach
        </select>
        <button type="submit" class="bg-[#159B78] text-white px-5 py-2.5 rounded-xl font-semibold hover:bg-[#128a6a] transition">Filter</button>
    </form>
</x-admin-card>

<x-admin-card>
    <div class="overflow-x-auto">
        <table class="record-list w-full text-sm">
        <thead class="bg-[#F8FAFC] text-[#182230]/60 text-xs uppercase">
            <tr>
                <th class="text-left px-4 py-3">Image</th>
                <th class="text-left px-4 py-3">Title</th>
                <th class="text-left px-4 py-3">Category</th>
                <th class="text-left px-4 py-3">Price</th>
                <th class="text-left px-4 py-3">Status</th>
                <th class="text-left px-4 py-3">Featured</th>
                <th class="text-right px-4 py-3">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-[#EEF2F6]">
            @forelse($properties as $property)
                <tr class="hover:bg-[#F8FAFC]">
                    <td data-label="Image" class="px-4 py-3">
                        @if($property->mainImage->first())
                            <img src="{{ asset('storage/' . $property->mainImage->first()->image_path) }}" class="w-14 h-10 object-cover rounded-lg">
                        @else
                            <div class="w-14 h-10 bg-[#EEF2F6] rounded-lg flex items-center justify-center text-xs text-[#182230]/40">No img</div>
                        @endif
                    </td>
                    <td data-label="Title" class="px-4 py-3 font-medium text-[#142B45]">{{ $property->title }}</td>
                    <td data-label="Category" class="px-4 py-3 text-[#182230]/70">{{ ucfirst($property->category) }}</td>
                    <td data-label="Price" class="px-4 py-3 text-[#159B78] font-semibold">LKR {{ number_format($property->price) }}</td>
                    <td data-label="Status" class="px-4 py-3">
                        @php
    $badgeTone = match($property->status) {
        'published' => 'green',
        'draft' => 'gray',
        'sold' => 'red',
        'rented' => 'blue',
        default => 'yellow',
    };
@endphp
<x-admin-badge tone="{{ $badgeTone }}">
    {{ ucfirst($property->status) }}
</x-admin-badge>
                    </td>
                    <td data-label="Featured" class="px-4 py-3">
                        @if($property->is_featured)
                            <span class="text-[#159B78]">Yes</span>
                        @else
                            No
                        @endif
                    </td>
                    <td data-label="Actions" class="px-4 py-3 text-right space-x-2">
                        <a href="{{ route('admin.properties.edit', $property) }}" class="text-[#142B45] hover:underline text-xs font-medium">Edit</a>
                        <a href="{{ route('admin.properties.show', $property) }}" class="text-[#159B78] hover:underline text-xs font-medium">View</a>
                        <form method="POST" action="{{ route('admin.properties.destroy', $property) }}" class="inline" onsubmit="return confirm('Delete this property?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-500 hover:underline text-xs font-medium">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="px-4 py-8 text-center text-[#182230]/50">No properties found.</td></tr>
            @endforelse
        </tbody>
    </table>
    </div>
</x-admin-card>

<div class="mt-6">{{ $properties->links() }}</div>
@endsection