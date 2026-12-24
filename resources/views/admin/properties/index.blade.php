@extends('admin.layout')

@section('title', 'Properties')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
    <h1 class="text-2xl font-bold text-[#142B45]">Properties</h1>
    <a href="{{ route('admin.properties.create') }}" class="bg-[#142B45] text-white px-5 py-2.5 rounded-xl font-semibold hover:bg-[#0e2034] transition text-center">+ Add Property</a>
</div>

<form method="GET" class="bg-white rounded-2xl shadow-sm border border-[#EEF2F6] p-4 mb-6 grid grid-cols-1 md:grid-cols-4 gap-3">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search title..." class="px-4 py-2.5 bg-[#F8FAFC] border border-[#EEF2F6] rounded-xl focus:ring-2 focus:ring-[#159B78] outline-none">
    <select name="status" class="px-4 py-2.5 bg-[#F8FAFC] border border-[#EEF2F6] rounded-xl focus:ring-2 focus:ring-[#159B78] outline-none">
        <option value="">All Status</option>
        @foreach(['draft','published','sold','rented','reserved'] as $s)
            <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
        @endforeach
    </select>
    <select name="category" class="px-4 py-2.5 bg-[#F8FAFC] border border-[#EEF2F6] rounded-xl focus:ring-2 focus:ring-[#159B78] outline-none">
        <option value="">All Categories</option>
        @foreach(['land','house','apartment','commercial','other'] as $c)
            <option value="{{ $c }}" {{ request('category') === $c ? 'selected' : '' }}>{{ ucfirst($c) }}</option>
        @endforeach
    </select>
    <button type="submit" class="bg-[#159B78] text-white px-5 py-2.5 rounded-xl font-semibold hover:bg-[#128a6a] transition">Filter</button>
</form>

<div class="bg-white rounded-2xl shadow-sm border border-[#EEF2F6] overflow-x-auto">
    <table class="w-full text-sm">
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
                    <td class="px-4 py-3">
                        @if($property->main_image)
                            <img src="{{ asset('storage/' . $property->main_image) }}" class="w-14 h-10 object-cover rounded-lg">
                        @else
                            <div class="w-14 h-10 bg-[#EEF2F6] rounded-lg flex items-center justify-center text-xs text-[#182230]/40">No img</div>
                        @endif
                    </td>
                    <td class="px-4 py-3 font-medium text-[#142B45]">{{ $property->title }}</td>
                    <td class="px-4 py-3 text-[#182230]/70">{{ ucfirst($property->category) }}</td>
                    <td class="px-4 py-3 text-[#159B78] font-semibold">LKR {{ number_format($property->price) }}</td>
                    <td class="px-4 py-3">
                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold
                            @if($property->status === 'published') bg-green-100 text-green-700
                            @elseif($property->status === 'draft') bg-gray-100 text-gray-700
                            @elseif($property->status === 'sold') bg-red-100 text-red-700
                            @elseif($property->status === 'rented') bg-blue-100 text-blue-700
                            @else bg-yellow-100 text-yellow-700 @endif">
                            {{ ucfirst($property->status) }}
                        </span>
                    </td>
                    <td class="px-4 py-3">
                        @if($property->is_featured)
                            <span class="text-[#159B78]"><i data-lucide="star" class="w-4 h-4 inline"></i></span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-right space-x-2">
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

<div class="mt-6">{{ $properties->links() }}</div>
@endsection