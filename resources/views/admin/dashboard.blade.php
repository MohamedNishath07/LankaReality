@extends('admin.layout')

@section('content')
<div class="ad-overview mb-8 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
    <div>
        <h1 class="text-2xl lg:text-3xl font-bold text-[#142B45]">Dashboard</h1>
        <p class="text-[#182230]/60">Welcome back, {{ auth()->user()->name }}.</p>
    </div>
    <div class="ad-head-actions flex items-center gap-3">
        <div id="admin-notifications" class="relative">
            <button type="button" id="admin-notifications-toggle" aria-controls="admin-notifications-panel" aria-expanded="false" aria-label="Notifications"
                class="relative flex h-11 w-11 items-center justify-center rounded-xl border border-[#EEF2F6] bg-white text-[#142B45] shadow-sm transition hover:bg-[#F8FAFC] focus:outline-none focus:ring-2 focus:ring-[#159B78]">
                @include('admin.partials.icon', ['symbol' => 'bell'])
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
                                        @include('admin.partials.icon', ['symbol' => 'check'])
                                    @else
                                        @include('admin.partials.icon', ['symbol' => $notification->data['event'] === 'inquiry' ? 'message-circle' : ($notification->data['event'] === 'property_request' ? 'file-plus-2' : 'building')])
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
            @include('admin.partials.icon', ['symbol' => 'plus'])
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

<!-- Dashboard KPIs -->
<div class="ad-stats mb-8 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
    @foreach ([
        ['label' => 'Total Properties', 'value' => $stats['total_properties'], 'detail' => 'Across all listing statuses', 'icon' => 'building-2', 'tone' => 'bg-blue-50 text-blue-700'],
        ['label' => 'Published Listings', 'value' => $stats['published_properties'], 'detail' => 'Live on your website', 'icon' => 'badge-check', 'tone' => 'bg-emerald-50 text-emerald-700'],
        ['label' => 'Pending Requests', 'value' => $stats['pending_requests'], 'detail' => 'Waiting for your review', 'icon' => 'clipboard-clock', 'tone' => 'bg-amber-50 text-amber-700'],
        ['label' => 'Unread Inquiries', 'value' => $stats['unread_inquiries'], 'detail' => number_format($stats['total_inquiries']).($stats['total_inquiries'] === 1 ? ' message received' : ' messages received'), 'icon' => 'messages-square', 'tone' => 'bg-violet-50 text-violet-700'],
    ] as $stat)
        <article class="group rounded-2xl border border-[#E6EBF1] bg-white p-5 shadow-sm transition duration-200 hover:-translate-y-0.5 hover:shadow-md">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-sm font-medium text-[#182230]/60">{{ $stat['label'] }}</p>
                    <p class="mt-3 text-3xl font-bold tracking-tight text-[#142B45]">{{ number_format($stat['value']) }}</p>
                    <p class="mt-2 text-xs text-[#182230]/50">{{ $stat['detail'] }}</p>
                </div>
                <span class="flex h-11 w-11 flex-shrink-0 items-center justify-center rounded-xl {{ $stat['tone'] }}">
                    @include('admin.partials.icon', ['symbol' => $stat['icon']])
                </span>
            </div>
        </article>
    @endforeach
</div>

<!-- Analytics -->
<div class="ad-analytics mb-8 grid grid-cols-1 gap-6 xl:grid-cols-3">
    <section class="rounded-2xl border border-[#E6EBF1] bg-white p-5 shadow-sm xl:col-span-2 sm:p-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
            <div>
                <h2 class="text-lg font-bold text-[#142B45]">Activity over time</h2>
                <p class="mt-1 text-sm text-[#182230]/55">New properties and customer inquiries</p>
            </div>
            <form method="GET" action="{{ route('admin.dashboard') }}" class="flex items-center gap-2">
                <label for="activity-period" class="sr-only">Chart date range</label>
                <select id="activity-period" name="period" class="rounded-lg border border-[#E6EBF1] bg-[#F8FAFC] px-3 py-2 text-sm text-[#182230] focus:ring-2 focus:ring-[#159B78]">
                    <option value="7" {{ $period === 7 ? 'selected' : '' }}>Last 7 days</option>
                    <option value="30" {{ $period === 30 ? 'selected' : '' }}>Last 30 days</option>
                    <option value="90" {{ $period === 90 ? 'selected' : '' }}>Last 90 days</option>
                </select>
                <button type="submit" class="rounded-lg bg-[#142B45] px-3 py-2 text-sm font-medium text-white transition hover:bg-[#0e2034]">Apply</button>
            </form>
        </div>

        <div class="mt-5 flex flex-wrap items-center gap-x-5 gap-y-2 text-xs font-medium text-[#182230]/65">
            <span class="inline-flex items-center gap-2"><span class="h-2.5 w-2.5 rounded-full bg-[#142B45]"></span>Properties</span>
            <span class="inline-flex items-center gap-2"><span class="h-2.5 w-2.5 rounded-full bg-[#159B78]"></span>Inquiries</span>
        </div>

        <div class="ad-chart mt-3 w-full">
            <svg viewBox="0 0 760 230" role="img" aria-label="Daily property and inquiry activity for the last {{ $period }} days" class="h-auto w-full overflow-visible">
                @foreach($chartAxisTicks as $tick)
                    <line x1="{{ $chartStartX }}" y1="{{ $tick['y'] }}" x2="{{ $chartEndX }}" y2="{{ $tick['y'] }}" stroke="#E8EDF2" stroke-dasharray="4 5"></line>
                    @if($loop->first || $loop->last || $chartAxisTicks->first()['value'] % 3 === 0)
                        <text x="30" y="{{ $tick['y'] + 4 }}" text-anchor="end" fill="#526579" font-size="11">{{ $tick['value'] }}</text>
                    @endif
                @endforeach

                <polyline points="{{ $propertyPoints }}" fill="none" stroke="#142B45" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"></polyline>
                <polyline points="{{ $inquiryPoints }}" fill="none" stroke="#159B78" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"></polyline>

                @foreach($chartData as $point)
                    <circle cx="{{ $point['x'] }}" cy="{{ $point['properties_y'] }}" r="2.5" fill="#142B45">
                        <title>{{ $point['label'] }}: {{ $point['properties'] }} properties</title>
                    </circle>
                    <circle cx="{{ $point['x'] }}" cy="{{ $point['inquiries_y'] }}" r="2.5" fill="#159B78">
                        <title>{{ $point['label'] }}: {{ $point['inquiries'] }} inquiries</title>
                    </circle>
                @endforeach

                @foreach($chartDateLabels as $dateLabel)
                    <text x="{{ $dateLabel['x'] }}" y="220" text-anchor="{{ $loop->first ? 'start' : ($loop->last ? 'end' : 'middle') }}" fill="#526579" font-size="11">{{ $dateLabel['label'] }}</text>
                @endforeach
            </svg>
        </div>
        <details class="ad-daily">
            <summary>Daily activity</summary>
            <div role="region" tabindex="0" aria-label="Daily activity totals">
                <table>
                    <thead><tr><th scope="col">Date</th><th scope="col">Properties</th><th scope="col">Inquiries</th></tr></thead>
                    <tbody>
                        @foreach($chartData as $day)
                            <tr>
                                <th scope="row">{{ $day['label'] }}</th>
                                <td>{{ number_format($day['properties']) }}</td>
                                <td>{{ number_format($day['inquiries']) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </details>
        @unless($chartHasActivity)
            <p class="mt-1 text-center text-xs text-[#182230]/45">No activity in this date range yet.</p>
        @endunless
    </section>

    <section class="rounded-2xl border border-[#E6EBF1] bg-white p-5 shadow-sm sm:p-6">
        <div>
            <h2 class="text-lg font-bold text-[#142B45]">Property breakdown</h2>
            <p class="mt-1 text-sm text-[#182230]/55">Listings by current status</p>
        </div>

        <div class="mt-6 flex flex-col items-center gap-6 sm:flex-row xl:flex-col 2xl:flex-row">
            <div class="relative h-40 w-40 flex-shrink-0 rounded-full" style="background: {{ $portfolioBackground }}">
                <div class="absolute inset-5 flex flex-col items-center justify-center rounded-full bg-white">
                    <span class="text-2xl font-bold text-[#142B45]">{{ number_format($portfolioTotal) }}</span>
                    <span class="text-xs text-[#182230]/50">{{ $stats['total_properties'] === 1 ? 'property' : 'properties' }}</span>
                </div>
            </div>

            <div class="w-full space-y-3">
                @forelse($portfolioLegend as $status)
                    <div class="flex items-center justify-between gap-3 text-sm">
                        <span class="flex min-w-0 items-center gap-2 text-[#182230]/70">
                            <span class="h-2.5 w-2.5 flex-shrink-0 rounded-full" style="background-color: {{ $status['color'] }}"></span>
                            <span class="truncate">{{ $status['label'] }}</span>
                        </span>
                        <span class="flex flex-shrink-0 items-center gap-2 font-semibold text-[#142B45]">
                            {{ number_format($status['count']) }}
                            <span class="w-9 text-right text-xs font-normal text-[#182230]/45">{{ $status['percentage'] }}%</span>
                        </span>
                    </div>
                @empty
                    <p class="text-center text-sm text-[#182230]/50">No properties to show yet.</p>
                @endforelse
            </div>
        </div>
    </section>
</div>

<div class="ad-recent grid grid-cols-1 lg:grid-cols-2 gap-8">
    <!-- Recent Submissions -->
    <div class="bg-white p-6 rounded-2xl border border-[#EEF2F6] shadow-sm">
        <h3 class="text-lg font-bold text-[#142B45] mb-6"><a href="{{ route('admin.property-requests.index') }}">Recent Submissions <x-marketplace-icon name="arrow"/></a></h3>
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
        <h3 class="text-lg font-bold text-[#142B45] mb-6"><a href="{{ route('admin.inquiries.index') }}">Recent Inquiries <x-marketplace-icon name="arrow"/></a></h3>
        @if ($recentInquiries->count() > 0)
            <div class="space-y-4">
                @foreach ($recentInquiries as $inquiry)
                    <div class="flex items-center gap-4 p-3 rounded-lg border border-[#EEF2F6] hover:bg-[#F8FAFC] transition">
                        <div class="w-10 h-10 rounded-full bg-[#EEF2F6] flex items-center justify-center text-[#159B78] font-semibold text-sm">
                            {{ strtoupper(substr($inquiry->customer_name, 0, 1)) }}
                        </div>
                        <div class="flex-1">
                            <p class="font-medium text-[#182230] text-sm">{{ $inquiry->customer_name }}</p>
                            <p class="text-xs text-[#182230]/50">{{ optional($inquiry->property)->title ?? $inquiry->subject ?? 'General inquiry' }}</p>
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
