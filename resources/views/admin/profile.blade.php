@extends('admin.layout')

@section('title', 'Admin Profile')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4">
        <div>
            <h1 class="text-2xl lg:text-3xl font-bold text-[#142B45]">Admin Profile</h1>
            <p class="text-[#182230]/60 mt-1">Manage your account details and security.</p>
        </div>
        <span class="inline-flex items-center gap-2 self-start md:self-auto px-3 py-1.5 rounded-full bg-[#EEF2F6] text-[#182230]/70 text-xs font-semibold">
            @include('admin.partials.icon', ['symbol' => 'shield-check'])
            Signed in as {{ $user->role === 'admin' ? 'Administrator' : ucfirst($user->role) }}
        </span>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-[17rem_minmax(0,1fr)] gap-6 items-start">
        <!-- Profile summary -->
        <div class="bg-white rounded-2xl shadow-sm border border-[#EEF2F6] overflow-hidden">
            <div class="h-24 bg-gradient-to-r from-[#142B45] to-[#159B78]"></div>
            <div class="px-5 pb-5">
                <div class="-mt-9 mb-3 flex justify-center">
                    <div class="h-20 w-20 rounded-full border-4 border-white bg-[#142B45] text-white flex items-center justify-center text-2xl font-bold shadow-md overflow-hidden">
                        @if(!empty($user->avatar))
                            <img src="{{ Str::startsWith($user->avatar, 'http') ? $user->avatar : asset('storage/' . $user->avatar) }}" alt="{{ $user->name }}" class="w-full h-full object-cover">
                        @else
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        @endif
                    </div>
                </div>

                <div class="text-center">
                    <h2 class="text-lg font-bold text-[#142B45]">{{ $user->name }}</h2>
                    <p class="text-sm text-[#182230]/60 break-all">{{ $user->email }}</p>

                    <div class="flex flex-wrap justify-center gap-2 mt-3">
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-green-100 text-green-700 text-xs font-semibold">
                            @include('admin.partials.icon', ['symbol' => 'shield'])
                            {{ $user->role === 'admin' ? 'Administrator' : ucfirst($user->role) }}
                        </span>
                        @if(!empty($user->email_verified_at))
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-blue-100 text-blue-700 text-xs font-semibold">
                                @include('admin.partials.icon', ['symbol' => 'check-check'])
                                Email verified
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-amber-100 text-amber-700 text-xs font-semibold">
                                @include('admin.partials.icon', ['symbol' => 'clock'])
                                Email unverified
                            </span>
                        @endif
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3 mt-5 pt-4 border-t border-[#EEF2F6]">
                    <div class="text-center">
                        <p class="text-xl font-bold text-[#142B45]">{{ $properties_count }}</p>
                        <p class="text-xs text-[#182230]/50">Properties</p>
                    </div>
                    <div class="text-center">
                        <p class="text-xl font-bold text-[#142B45]">{{ $user->created_at->format('M Y') }}</p>
                        <p class="text-xs text-[#182230]/50">Member since</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Account panels -->
        <div class="bg-white rounded-2xl shadow-sm border border-[#EEF2F6] overflow-hidden">
            <div class="flex gap-1 border-b border-[#EEF2F6] px-3 sm:px-5 overflow-x-auto" role="tablist" aria-label="Profile sections">
                <button type="button" data-tab="details" class="tab-btn px-2 sm:px-4 py-3.5 text-sm font-semibold whitespace-nowrap border-b-2 border-[#159B78] text-[#142B45]">Profile details</button>
                <button type="button" data-tab="security" class="tab-btn px-2 sm:px-4 py-3.5 text-sm font-semibold whitespace-nowrap border-b-2 border-transparent text-[#182230]/55 hover:text-[#142B45]">Security</button>
            </div>

            <div class="p-5 sm:p-6">
                <!-- Profile details -->
                <div data-panel="details">
                    <form method="POST" action="{{ route('admin.profile.update') }}" enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="name" class="block text-sm font-medium text-[#182230] mb-1.5">Full name</label>
                                <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required
                                    class="w-full px-4 py-2.5 bg-[#F8FAFC] border border-[#EEF2F6] rounded-xl focus:ring-2 focus:ring-[#159B78] outline-none @error('name') border-red-500 @enderror">
                                @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="email" class="block text-sm font-medium text-[#182230] mb-1.5">Email address</label>
                                <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required
                                    class="w-full px-4 py-2.5 bg-[#F8FAFC] border border-[#EEF2F6] rounded-xl focus:ring-2 focus:ring-[#159B78] outline-none @error('email') border-red-500 @enderror">
                                @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div>
                            <label for="phone" class="block text-sm font-medium text-[#182230] mb-1.5">Phone number</label>
                            <input type="tel" id="phone" name="phone" value="{{ old('phone', $user->phone) }}"
                                class="w-full px-4 py-2.5 bg-[#F8FAFC] border border-[#EEF2F6] rounded-xl focus:ring-2 focus:ring-[#159B78] outline-none @error('phone') border-red-500 @enderror">
                            <p class="text-xs text-[#182230]/45 mt-1">Optional. Used for account contact only.</p>
                            @error('phone') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-[#182230] mb-1.5">Profile picture</label>
                                <div class="flex items-center gap-4 mb-2">
                                    @if(!empty($user->avatar))
                                        <img src="{{ asset('storage/' . $user->avatar) }}" class="w-16 h-16 rounded-full object-cover border-2 border-[#EEF2F6]" alt="Avatar">
                                    @else
                                        <div class="w-16 h-16 rounded-full bg-[#EEF2F6] flex items-center justify-center text-[#182230]/40 text-xs font-medium">
                                            {{ strtoupper(substr($user->name, 0, 1)) }}
                                        </div>
                                    @endif
                                </div>
                                <input type="file" name="avatar" accept="image/*"
                                    class="w-full px-4 py-2.5 bg-[#F8FAFC] border border-[#EEF2F6] rounded-xl focus:ring-2 focus:ring-[#159B78] outline-none @error('avatar') border-red-500 @enderror">
                                @error('avatar') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                                <p class="text-xs text-[#182230]/45 mt-1">JPG, PNG or WebP. Max 2 MB.</p>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center gap-3 pt-2">
                            <button type="submit" class="bg-[#142B45] text-white px-5 py-2.5 rounded-xl font-semibold hover:bg-[#0e2034] transition">Save changes</button>
                            <span class="text-xs text-[#182230]/45">Changes apply immediately to your account.</span>
                        </div>
                    </form>
                </div>

                <!-- Security -->
                <div data-panel="security" hidden>
                    <form method="POST" action="{{ route('admin.profile.updatePassword') }}" class="space-y-4 max-w-xl">
                        @csrf
                        @method('PUT')

                        <div>
                            <label for="current_password" class="block text-sm font-medium text-[#182230] mb-1.5">Current password</label>
                            <input type="password" id="current_password" name="current_password" required autocomplete="current-password"
                                class="w-full px-4 py-2.5 bg-[#F8FAFC] border border-[#EEF2F6] rounded-xl focus:ring-2 focus:ring-[#159B78] outline-none @error('current_password') border-red-500 @enderror">
                            @error('current_password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="password" class="block text-sm font-medium text-[#182230] mb-1.5">New password</label>
                                <input type="password" id="password" name="password" required autocomplete="new-password"
                                    class="w-full px-4 py-2.5 bg-[#F8FAFC] border border-[#EEF2F6] rounded-xl focus:ring-2 focus:ring-[#159B78] outline-none @error('password') border-red-500 @enderror">
                                @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="password_confirmation" class="block text-sm font-medium text-[#182230] mb-1.5">Confirm new password</label>
                                <input type="password" id="password_confirmation" name="password_confirmation" required autocomplete="new-password"
                                    class="w-full px-4 py-2.5 bg-[#F8FAFC] border border-[#EEF2F6] rounded-xl focus:ring-2 focus:ring-[#159B78] outline-none @error('password_confirmation') border-red-500 @enderror">
                                @error('password_confirmation') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <p class="text-xs text-[#182230]/50">Use at least 8 characters. Do not reuse your current password.</p>

                        <div class="flex flex-wrap items-center gap-3 pt-2">
                            <button type="submit" class="bg-[#159B78] text-white px-5 py-2.5 rounded-xl font-semibold hover:bg-[#128a6a] transition">Update password</button>
                        </div>
                    </form>

                    <div class="mt-6 pt-5 border-t border-[#EEF2F6] max-w-xl">
                        <h3 class="text-sm font-semibold text-[#142B45] mb-1">Account status</h3>
                        <div class="flex flex-wrap gap-2 text-xs">
                            <span class="px-2.5 py-1 rounded-full bg-[#EEF2F6] text-[#182230]/70 font-semibold">
                                {{ $user->email_verified_at ? 'Email verified' : 'Email not verified' }}
                            </span>
                            <span class="px-2.5 py-1 rounded-full bg-[#EEF2F6] text-[#182230]/70 font-semibold">
                                Role: {{ $user->role === 'admin' ? 'Administrator' : ucfirst($user->role) }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const tabs = document.querySelectorAll('[data-tab]');
        const panels = document.querySelectorAll('[data-panel]');

        const activate = (tab) => {
            tabs.forEach((t) => {
                const active = t === tab;
                t.setAttribute('aria-selected', String(active));
                t.tabIndex = active ? 0 : -1;
                t.classList.toggle('border-[#159B78]', active);
                t.classList.toggle('text-[#142B45]', active);
                t.classList.toggle('border-transparent', !active);
                t.classList.toggle('text-[#182230]/55', !active);
            });

            panels.forEach((panel) => {
                panel.hidden = panel.dataset.panel !== tab.dataset.tab;
            });
        };

        tabs.forEach((tab, index) => {
            const panel = document.querySelector('[data-panel="' + tab.dataset.tab + '"]');
            tab.id = 'tab-' + tab.dataset.tab;
            panel.id = 'panel-' + tab.dataset.tab;
            tab.setAttribute('role', 'tab');
            tab.setAttribute('aria-controls', panel.id);
            panel.setAttribute('role', 'tabpanel');
            panel.setAttribute('aria-labelledby', tab.id);
            tab.addEventListener('click', () => activate(tab));
            tab.addEventListener('keydown', event => {
                if (!['ArrowRight','ArrowLeft'].includes(event.key)) return;
                event.preventDefault();
                const step = event.key === 'ArrowRight' ? 1 : -1;
                const next = tabs[(index + step + tabs.length) % tabs.length];
                activate(next);
                next.focus();
            });
        });
        activate([...tabs].find(t => !document.getElementById(t.getAttribute('aria-controls')).hidden) || tabs[0]);
    });
</script>
@endsection