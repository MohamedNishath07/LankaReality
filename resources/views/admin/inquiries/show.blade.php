@extends('admin.layout')

@section('title', 'Inquiry Detail')

@section('content')
<div class="max-w-2xl">
    <h1 class="text-xl lg:text-2xl font-bold text-[#142B45] mb-6">Inquiry Detail</h1>
    <a class="block mb-4 text-sm" href="{{ route('admin.inquiries.index') }}">All messages</a>

    <div class="bg-white rounded-2xl shadow-sm border border-[#EEF2F6] p-4 lg:p-6 space-y-4">
        <div class="flex flex-wrap gap-2"><span class="text-[#182230]/50">Name:</span> <strong class="break-all">{{ $inquiry->customer_name }}</strong></div>
        <div class="flex flex-wrap gap-2"><span class="text-[#182230]/50">Email:</span> <strong class="break-all">{{ $inquiry->customer_email }}</strong></div>
        <div class="flex flex-wrap gap-2"><span class="text-[#182230]/50">Phone:</span> <strong>{{ $inquiry->customer_phone ?? '-' }}</strong></div>
        <div class="flex flex-wrap gap-2"><span class="text-[#182230]/50">{{ $inquiry->property_id ? 'Property' : 'Subject' }}</span> <strong>{{ $inquiry->property?->title ?? $inquiry->subject ?? 'General inquiry' }}</strong></div>
        <div class="flex flex-wrap gap-2"><span class="text-[#182230]/50">Date:</span> <strong>{{ $inquiry->created_at->format('M d, Y H:i') }}</strong></div>
        <div>
            <span class="text-[#182230]/50">Message:</span>
            <p class="mt-2 text-[#182230]/70 leading-relaxed break-words">{{ $inquiry->message }}</p>
        </div>
    </div>

    <div class="mt-4 flex flex-col sm:flex-row gap-3">
        <form method="POST" action="{{ route('admin.inquiries.unread', $inquiry) }}">
            @csrf
            @method('PATCH')
            <button class="rounded-xl border px-4 py-2 text-sm">Mark unread</button>
        </form>
        <a href="mailto:{{ $inquiry->customer_email }}" class="bg-[#142B45] text-white px-5 py-2.5 rounded-xl font-semibold hover:bg-[#0e2034] transition text-center">Reply via Email</a>
        @if($inquiry->customer_phone)
            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $inquiry->customer_phone) }}" target="_blank" class="bg-[#159B78] text-white px-5 py-2.5 rounded-xl font-semibold hover:bg-[#128a6a] transition text-center">WhatsApp</a>
        @endif
    </div>
</div>
@endsection