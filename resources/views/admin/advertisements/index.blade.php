@extends('admin.layout')

@section('title', 'Advertisements')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
    <h1 class="text-2xl font-bold text-[#142B45]">Advertisements</h1>
    <a href="{{ route('admin.advertisements.create') }}" class="bg-[#142B45] text-white px-5 py-2.5 rounded-xl font-semibold hover:bg-[#0e2034] transition text-center">+ Add Advertisement</a>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-[#EEF2F6] overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-[#F8FAFC] text-[#182230]/60 text-xs uppercase">
            <tr>
                <th class="text-left px-4 py-3">Image</th>
                <th class="text-left px-4 py-3">Title</th>
                <th class="text-left px-4 py-3">Order</th>
                <th class="text-left px-4 py-3">Duration</th>
                <th class="text-left px-4 py-3">Active</th>
                <th class="text-right px-4 py-3">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-[#EEF2F6]">
            @forelse($advertisements as $ad)
                <tr class="hover:bg-[#F8FAFC]">
                    <td class="px-4 py-3">
                        @if($ad->image_path)
                            <img src="{{ asset('storage/' . $ad->image_path) }}" class="w-20 h-12 object-cover rounded-lg">
                        @endif
                    </td>
                    <td class="px-4 py-3 font-medium text-[#142B45]">{{ $ad->title }}</td>
                    <td class="px-4 py-3">{{ $ad->sort_order }}</td>
                    <td class="px-4 py-3">{{ $ad->duration }} months</td>
                    <td class="px-4 py-3">
                        <form method="POST" action="{{ route('admin.advertisements.toggle', $ad) }}" class="inline">
                            @csrf
                            <button type="submit" class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $ad->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700' }}">
                                {{ $ad->is_active ? 'Active' : 'Inactive' }}
                            </button>
                        </form>
                    </td>
                    <td class="px-4 py-3 text-right space-x-2">
                        <a href="{{ route('admin.advertisements.edit', $ad) }}" class="text-[#142B45] hover:underline text-xs font-medium">Edit</a>
                        <form method="POST" action="{{ route('admin.advertisements.destroy', $ad) }}" class="inline" onsubmit="return confirm('Delete?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-500 hover:underline text-xs font-medium">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-4 py-8 text-center text-[#182230]/50">No advertisements found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection