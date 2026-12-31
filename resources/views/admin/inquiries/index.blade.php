@extends('admin.layout')

@section('title', 'Customer Messages')

@section('content')
<h1 class="text-2xl font-bold text-[#142B45] mb-6">Customer Messages</h1>
<div class="ad-tabs">
    <a href="{{ route('admin.inquiries.index') }}" @if(!request('status')) aria-current="page" @endif>All messages</a>
    <a href="?status=unread" @if(request('status') === 'unread') aria-current="page" @endif>Unread</a>
    <a href="?status=read" @if(request('status') === 'read') aria-current="page" @endif>Read</a>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-[#EEF2F6] overflow-x-auto">
    <table class="record-list w-full text-sm">
        <thead class="bg-[#F8FAFC] text-[#182230]/60 text-xs uppercase">
            <tr>
                <th class="text-left px-4 py-3">Name</th>
                <th class="text-left px-4 py-3">Email</th>
                <th class="text-left px-4 py-3">Property or subject</th>
                <th class="text-left px-4 py-3">Status</th>
                <th class="text-left px-4 py-3">Date</th>
                <th class="text-right px-4 py-3">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-[#EEF2F6]">
            @forelse($inquiries as $inquiry)
                <tr class="hover:bg-[#F8FAFC]">
                    <td data-label="Name" class="px-4 py-3 font-medium text-[#142B45]">{{ $inquiry->customer_name }}</td>
                    <td data-label="Email" class="px-4 py-3 text-[#182230]/70">{{ $inquiry->customer_email }}</td>
                    <td data-label="Property or subject" class="px-4 py-3 text-[#182230]/70">{{ $inquiry->property?->title ?? $inquiry->subject ?? 'General' }}</td>
                    <td data-label="Status" class="px-4 py-3">
                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $inquiry->is_read ? 'bg-gray-100 text-gray-700' : 'bg-yellow-100 text-yellow-700' }}">
                            {{ $inquiry->is_read ? 'Read' : 'Unread' }}
                        </span>
                    </td>
                    <td data-label="Date" class="px-4 py-3 text-[#182230]/50">{{ $inquiry->created_at->format('M d, Y') }}</td>
                    <td data-label="Actions" class="px-4 py-3 text-right space-x-2">
                        <a href="{{ route('admin.inquiries.show', $inquiry) }}" class="text-[#142B45] hover:underline text-xs font-medium">View</a>
                        <form method="POST" action="{{ route('admin.inquiries.destroy', $inquiry) }}" class="inline" onsubmit="return confirm('Delete?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-500 hover:underline text-xs font-medium">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-4 py-8 text-center text-[#182230]/50">No inquiries found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">{{ $inquiries->links() }}</div>
@endsection