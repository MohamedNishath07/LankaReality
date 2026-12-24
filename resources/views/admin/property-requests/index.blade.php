@extends('admin.layout')

@section('title', 'Property Requests')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold text-[#142B45]">Property Requests</h1>
</div>

<form method="GET" class="bg-white rounded-2xl shadow-sm border border-[#EEF2F6] p-4 mb-6 grid grid-cols-1 md:grid-cols-3 gap-3">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search title, seller, ref..." class="px-4 py-2.5 bg-[#F8FAFC] border border-[#EEF2F6] rounded-xl focus:ring-2 focus:ring-[#159B78] outline-none">
    <select name="status" class="px-4 py-2.5 bg-[#F8FAFC] border border-[#EEF2F6] rounded-xl focus:ring-2 focus:ring-[#159B78] outline-none">
        <option value="">All Status</option>
        @foreach(['pending','approved','rejected'] as $s)
            <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
        @endforeach
    </select>
    <button type="submit" class="bg-[#159B78] text-white px-5 py-2.5 rounded-xl font-semibold hover:bg-[#128a6a] transition">Filter</button>
</form>

<div class="bg-white rounded-2xl shadow-sm border border-[#EEF2F6] overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-[#F8FAFC] text-[#182230]/60 text-xs uppercase">
            <tr>
                <th class="text-left px-4 py-3">Ref</th>
                <th class="text-left px-4 py-3">Title</th>
                <th class="text-left px-4 py-3">Seller</th>
                <th class="text-left px-4 py-3">Category</th>
                <th class="text-left px-4 py-3">Price</th>
                <th class="text-left px-4 py-3">Status</th>
                <th class="text-right px-4 py-3">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-[#EEF2F6]">
            @forelse($requests as $req)
                <tr class="hover:bg-[#F8FAFC]">
                    <td class="px-4 py-3 font-mono text-xs">{{ $req->reference_number }}</td>
                    <td class="px-4 py-3 font-medium text-[#142B45]">{{ $req->title }}</td>
                    <td class="px-4 py-3 text-[#182230]/70">{{ $req->seller_name }}</td>
                    <td class="px-4 py-3 text-[#182230]/70">{{ ucfirst($req->category) }}</td>
                    <td class="px-4 py-3 text-[#159B78] font-semibold">LKR {{ number_format($req->price) }}</td>
                    <td class="px-4 py-3">
                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold
                            @if($req->status === 'approved') bg-green-100 text-green-700
                            @elseif($req->status === 'pending') bg-yellow-100 text-yellow-700
                            @else bg-red-100 text-red-700 @endif">
                            {{ ucfirst($req->status) }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-right space-x-2">
                        <a href="{{ route('admin.property-requests.show', $req) }}" class="text-[#142B45] hover:underline text-xs font-medium">View</a>
                        <a href="{{ route('admin.property-requests.edit', $req) }}" class="text-[#159B78] hover:underline text-xs font-medium">Edit</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="px-4 py-8 text-center text-[#182230]/50">No requests found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">{{ $requests->links() }}</div>
@endsection