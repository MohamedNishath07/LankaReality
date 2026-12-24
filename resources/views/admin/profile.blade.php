@extends('admin.layout')

@section('title', 'Admin Profile')

@section('content')
<div class="max-w-2xl">
    <h1 class="text-2xl font-bold text-[#142B45] mb-6">Admin Profile</h1>

    <div class="bg-white rounded-2xl shadow-sm border border-[#EEF2F6] p-6">
        <div class="flex items-center gap-4 mb-6">
            <div class="w-16 h-16 rounded-full bg-[#142B45] flex items-center justify-center text-white font-bold text-2xl">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <div>
                <h2 class="text-lg font-bold text-[#142B45]">{{ $user->name }}</h2>
                <p class="text-[#182230]/60">{{ $user->email }}</p>
                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-green-100 text-green-700 text-xs font-semibold">
                    <i data-lucide="check-circle" class="w-3 h-3"></i>
                    Administrator
                </span>
            </div>
        </div>

        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-[#182230] mb-1">Email Address</label>
                <p class="text-[#182230]/70">{{ $user->email }}</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-[#182230] mb-1">Role</label>
                <p class="text-[#182230]/70">{{ ucfirst($user->role ?? 'user') }}</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-[#182230] mb-1">Phone</label>
                <p class="text-[#182230]/70">{{ $user->phone ?? 'Not provided' }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
