@extends('admin.layout')

@section('content')
<div class="max-w-md mx-auto mt-10 lg:mt-0">
    <div class="bg-white rounded-3xl shadow-xl border border-[#EEF2F6] p-8 lg:p-12">
        <div class="text-center mb-8">
            @if (!empty($settings['logo']))
                <img src="{{ asset('storage/' . $settings['logo']) }}" alt="Logo" class="h-10 w-auto mx-auto mb-4">
            @else
                <div class="h-10 w-10 bg-[#142B45] rounded-lg flex items-center justify-center text-white font-bold text-lg mx-auto mb-4">
                    {{ strtoupper(substr($settings['website_name'] ?? 'LR', 0, 2)) }}
                </div>
            @endif
            <h2 class="text-2xl font-bold text-[#142B45] mb-2">Admin Login</h2>
            <p class="text-[#182230]/60">Sign in to manage your real estate platform</p>
        </div>

        <form method="POST" action="{{ route('admin.login.post') }}" class="space-y-5">
            @csrf

            <div>
                <label class="block text-sm font-medium text-[#182230] mb-2">Email Address</label>
                <input type="email" name="email" required value="{{ old('email') }}" class="w-full px-4 py-3 bg-[#F8FAFC] border border-[#EEF2F6] rounded-xl focus:ring-2 focus:ring-[#159B78] outline-none @error('email') border-red-500 @enderror">
                @error('email') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-[#182230] mb-2">Password</label>
                <input type="password" name="password" required class="w-full px-4 py-3 bg-[#F8FAFC] border border-[#EEF2F6] rounded-xl focus:ring-2 focus:ring-[#159B78] outline-none @error('password') border-red-500 @enderror">
                @error('password') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <input type="checkbox" name="remember" id="remember" class="w-4 h-4 text-[#159B78] border-[#EEF2F6] rounded focus:ring-[#159B78]">
                    <label for="remember" class="text-sm text-[#182230]/70">Remember me</label>
                </div>
            </div>

            <button type="submit" class="w-full bg-[#142B45] text-white py-4 rounded-xl font-semibold text-lg hover:bg-[#0e2034] transition shadow-lg">
                Sign In
            </button>
        </form>
    </div>
</div>
@endsection
