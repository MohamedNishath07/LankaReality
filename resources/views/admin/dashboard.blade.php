@extends('admin.layout')

@section('content')
<div class="mb-8 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
    <div>
        <h1 class="text-2xl lg:text-3xl font-bold text-[#142B45]">Dashboard</h1>
        <p class="text-[#182230]/60">Welcome back, {{ auth()->user()->name }}.</p>
    </div>
    <div class="flex items-center gap-3">
        <div id="admin-notifications" class="relative">
            <button type="button" id="admin-notifications-toggle" aria-controls="admin-notifications-panel" aria-expanded="false" aria-label="Notifications"
                class="relative flex h-11 w-11 items-center justify-center rounded-xl border border-[#EEF2F6] bg-white text-[#142B45] shadow-sm transition hover:bg-[#F8FAFC] focus:outline-none focus:ring-2 focus:ring-[#159B78]">
                <i data-lucide="bell" class="h-5 w-5"></i>
                @if($unreadNotificationsCount > 0)
                    <span class="absolute -right-1 -top-1 flex h-5 min-w-5 items-center justify-center rounded-full bg-red-500 px-1 text-[10px] font-bold text-white">
                        {{ $unreadNotificationsCount > 99 ? '99+' : $unreadNotificationsCount }}
                    </span>
                @endif
            </button>

            <div id="admin-notifications-panel" class="absolute right-0 top-full z-30 mt-3 hidden w-80 max-w-[calc(100vw_-_2rem)] overflow-hidden rounded-2xl border border-[#EEF2F6] bg-white shadow-xl">
                <div class="border-b border-[#EEF2F6] px-4 py-3">
                    <div class="flex items-center justify-between">
                        <h2 class="font-semibold text-[#142B45]">Notifications</h2>
                        @if($unreadNotificationsCount > 0)
                            <span class="text-xs font-medium text-[#182230]/50">{{ $unreadNotificationsCount }} unread</span>
                        @endif
                    </div>
                    <p class="mt-1 text-xs text-[#182230]/50">Select one to open it and mark it as viewed.</p>
                </div>

                <div class="max-h-96 overflow-y-auto">
                    @forelse($notifications as $notification)
                        <form method="POST" action="{{ route('admin.notifications.open', $notification->id) }}">
                            @csrf
                            <button type="submit" class="flex w-full items-start gap-3 border-b border-[#EEF2F6] px-4 py-3 text-left transition last:border-b-0 hover:bg-[#F8FAFC] {{ $notification->read_at ? 'bg-white' : 'bg-[#F8FAFC]' }}">
                                <span class="mt-0.5 flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-full {{ $notification->read_at ? 'bg-green-50 text-green-600' : 'bg-[#159B78]/10 text-[#159B78]' }}">
                                    @if($notification->read_at)
                                        <i data-lucide="check" class="h-4 w-4" aria-label="Viewed"></i>
                                    @else
                                        <i data-lucide="{{ $notification->data['event'] === 'inquiry' ? 'message-circle' : ($notification->data['event'] === 'property_request' ? 'file-plus-2' : 'building') }}" class="h-4 w-4"></i>
                                    @endif
                                </span>
                                <span class="min-w-0 flex-1">
                                    <span class="block text-sm font-semibold text-[#142B45]">{{ $notification->data['title'] }}</span>
                                    <span class="mt-0.5 block text-xs leading-relaxed text-[#182230]/70">{{ $notification->data['message'] }}</span>
                                    <span class="mt-1.5 block text-[11px] text-[#182230]/45">{{ $notification->created_at->diffForHumans() }}</span>
                                </span>
                            </button>
                        </form>
                    @empty
                        <p class="px-4 py-8 text-center text-sm text-[#182230]/50">No notifications yet.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <a href="{{ route('admin.properties.create') }}" class="bg-[#159B78] text-white px-5 py-2.5 rounded-xl font-medium hover:bg-[#107a5f] transition flex items-center gap-2 whitespace-nowrap">
            <i data-lucide="plus" class="w-4 h-4 flex-shrink-0"></i>
            Add Property
        </a>
    </div>
</div>

<script>
    const notificationsWrapper = document.getElementById('admin-notifications');
    const notificationsToggle = document.getElementById('admin-notifications-toggle');
    const notificationsPanel = document.getElementById('admin-notifications-panel');

    const closeNotifications = () => {
        notificationsPanel.classList.add('hidden');
        notificationsToggle.setAttribute('aria-expanded', 'false');
    };

    notificationsToggle.addEventListener('click', () => {
        const isOpen = notificationsToggle.getAttribute('aria-expanded') === 'true';
        notificationsPanel.classList.toggle('hidden', isOpen);
        notificationsToggle.setAttribute('aria-expanded', String(!isOpen));
    });

    document.addEventListener('click', (event) => {
        if (!notificationsWrapper.contains(event.target)) {
            closeNotifications();
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            closeNotifications();
        }
    });
</script>

<!-- Statistics Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    @foreach ([
        ['label' => 'Total Properties', 'value' => $stats['total_properties'], 'icon' => 'building', 'color' => 'bg-blue-50 text-blue-600 border-blue-200'],
        ['label' => 'Published', 'value' => $stats['published_properties'], 'icon' => 'check-circle', 'color' => 'bg-green-50 text-green-600 border-green-200'],
        ['label' => 'Pending Requests', 'value' => $stats['pending_requests'], 'icon' => 'clock', 'color' => 'bg-amber-50 text-amber-600 border-amber-200'],
        ['label' => 'Total Inquiries', 'value' => $stats['total_inquiries'], 'icon' => 'message-circle', 'color' => 'bg-indigo-50 text-indigo-600 border-indigo-200'],
    ] as $stat)
        <div class="bg-white p-6 rounded-2xl border {{ $stat['color'] }} shadow-sm">
            <div class="flex justify-between items-start mb-4">
                <div class="p-2 {{ str_replace('bg-', 'bg-', $stat['color']) }} rounded-lg">
                    <i-data-lucide="{{ $stat['icon'] }}" class="w-5 h-5"></i-data-lucide>
                </div>
                <span class="text-xs font-semibold text-[#182230]/50 uppercase">{{ $stat['label'] }}</span>
            </div>
            <div class="text-3xl font-bold text-[#142B45]">{{ number_format($stat['value']) }}</div>
        </div>
    @endforeach
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    <!-- Recent Submissions -->
    <div class="bg-white p-6 rounded-2xl border border-[#EEF2F6] shadow-sm">
        <h3 class="text-lg font-bold text-[#142B45] mb-6">Recent Submissions</h3>
        @if ($recentSubmissions->count() > 0)
            <div class="space-y-4">
                @foreach ($recentSubmissions as $request)
                    <div class="flex items-center gap-4 p-3 rounded-lg border border-[#EEF2F6] hover:bg-[#F8FAFC] transition">
                        <div class="w-10 h-10 rounded-full bg-[#EEF2F6] flex items-center justify-center text-[#142B45] font-semibold text-sm">
                            {{ strtoupper(substr($request->seller_name, 0, 1)) }}
                        </div>
                        <div class="flex-1">
                            <p class="font-medium text-[#182230] text-sm">{{ $request->property_title }}</p>
                            <p class="text-xs text-[#182230]/50">{{ $request->seller_name }} • {{ $request->city }}</p>
                        </div>
                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-semibold
                            @if($request->status === 'pending') bg-amber-50 text-amber-700
                            @elseif($request->status === 'approved') bg-green-50 text-green-700
                            @else bg-red-50 text-red-700 @endif">
                            {{ ucfirst($request->status) }}
                        </span>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-center text-[#182230]/50 text-sm py-8">No recent submissions.</p>
        @endif
    </div>

    <!-- Recent Inquiries -->
    <div class="bg-white p-6 rounded-2xl border border-[#EEF2F6] shadow-sm">
        <h3 class="text-lg font-bold text-[#142B45] mb-6">Recent Inquiries</h3>
        @if ($recentInquiries->count() > 0)
            <div class="space-y-4">
                @foreach ($recentInquiries as $inquiry)
                    <div class="flex items-center gap-4 p-3 rounded-lg border border-[#EEF2F6] hover:bg-[#F8FAFC] transition">
                        <div class="w-10 h-10 rounded-full bg-[#EEF2F6] flex items-center justify-center text-[#159B78] font-semibold text-sm">
                            {{ strtoupper(substr($inquiry->customer_name, 0, 1)) }}
                        </div>
                        <div class="flex-1">
                            <p class="font-medium text-[#182230] text-sm">{{ $inquiry->customer_name }}</p>
                            <p class="text-xs text-[#182230]/50">{{ optional($inquiry->property)->title ?? 'N/A' }}</p>
                        </div>
                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-semibold
                            @if(!$inquiry->is_read) bg-blue-50 text-blue-700 @else bg-[#EEF2F6] text-[#182230]/50 @endif">
                            {{ $inquiry->is_read ? 'Read' : 'Unread' }}
                        </span>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-center text-[#182230]/50 text-sm py-8">No recent inquiries.</p>
        @endif
    </div>
</div>
@endsection
