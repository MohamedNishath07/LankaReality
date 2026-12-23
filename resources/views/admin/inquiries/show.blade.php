@extends('admin.layout')

@section('title', 'Inquiry Detail')

@section('content')
<div class="max-w-2xl">
    <h1 class="text-2xl font-bold text-[#142B45] mb-6">Inquiry Detail</h1>

    <div class="bg-white rounded-2xl shadow-sm border border-[#EEF2F6] p-6 space-y-4">
        <div><span class="text-[#182230]/50">Name:</span> <strong>{{ $inquiry->name }}</strong></div>
        <div><span class="text-[#182230]/50">Email:</span> <strong>{{ $inquiry->email }}</strong></div>
        <div><span class="text-[#182230]/50">Phone:</span> <strong>{{ $inquiry->phone ?? '-' }}</strong></div>
        <div><span class="text-[#182230]/50">Property:</span> <strong>{{ $inquiry->property?->title ?? 'General inquiry' }}</strong></div>
        <div><span class="text-[#182230]/50">Date:</span> <strong>{{ $inquiry->created_at->format('M d, Y H:i') }}</strong></div>
        <div>
            <span class="text-[#182230]/50">Message:</span>
            <p class="mt-2 text-[#182230]/70 leading-relaxed">{{ $inquiry->message }}</p>
        </div>
    </div>

    <div class="mt-4 flex gap-3">
        <a href="mailto:{{ $inquiry->email }}" class="bg-[#142B45] text-white px-5 py-2.5 rounded-xl font-semibold hover:bg-[#0e2034] transition">Reply via Email</a>
        @if($inquiry->phone)
            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $inquiry->phone) }}" target="_blank" class="bg-[#159B78] text-white px-5 py-2.5 rounded-xl font-semibold hover:bg-[#128a6a] transition">WhatsApp</a>
        @endif
    </div>
</div>
@endsection