<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Advertisement;
use App\Models\Inquiry;
use App\Models\Property;
use App\Models\PropertyRequest;
use App\Models\User;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $period = request()->query('period', '30');
        $period = in_array($period, ['7', '30', '90'], true) ? (int) $period : 30;
        $periodStart = now()->startOfDay()->subDays($period - 1);
        $periodEnd = now()->endOfDay();

        $stats = [
            'total_properties' => Property::count(),
            'published_properties' => Property::published()->count(),
            'pending_requests' => PropertyRequest::pending()->count(),
            'approved_requests' => PropertyRequest::approved()->count(),
            'rejected_requests' => PropertyRequest::rejected()->count(),
            'featured_properties' => Property::featured()->count(),
            'total_inquiries' => Inquiry::count(),
            'unread_inquiries' => Inquiry::unread()->count(),
        ];

        $propertyActivity = Property::query()
            ->whereBetween('created_at', [$periodStart, $periodEnd])
            ->selectRaw('DATE(created_at) as activity_day, COUNT(*) as total')
            ->groupBy('activity_day')
            ->pluck('total', 'activity_day');

        $inquiryActivity = Inquiry::query()
            ->whereBetween('created_at', [$periodStart, $periodEnd])
            ->selectRaw('DATE(created_at) as activity_day, COUNT(*) as total')
            ->groupBy('activity_day')
            ->pluck('total', 'activity_day');

        $chartData = collect(range(0, $period - 1))
            ->map(function ($offset) use ($periodStart, $propertyActivity, $inquiryActivity) {
                $date = $periodStart->copy()->addDays($offset);
                $day = $date->toDateString();

                return [
                    'date' => $day,
                    'label' => $date->format('M j'),
                    'properties' => (int) $propertyActivity->get($day, 0),
                    'inquiries' => (int) $inquiryActivity->get($day, 0),
                ];
            })
            ->values();

        $chartMaxValue = max(1, (int) $chartData->max(
            fn ($day) => max($day['properties'], $day['inquiries'])
        ));
        $chartStartX = 40;
        $chartEndX = 740;
        $chartTopY = 30;
        $chartBottomY = 190;
        $chartData = $chartData->map(function ($day, $index) use (
            $period,
            $chartMaxValue,
            $chartStartX,
            $chartEndX,
            $chartTopY,
            $chartBottomY
        ) {
            $x = $period === 1
                ? ($chartStartX + $chartEndX) / 2
                : $chartStartX + ($index * ($chartEndX - $chartStartX) / ($period - 1));
            $plotHeight = $chartBottomY - $chartTopY;

            return array_merge($day, [
                'x' => $x,
                'properties_y' => $chartBottomY - ($day['properties'] / $chartMaxValue * $plotHeight),
                'inquiries_y' => $chartBottomY - ($day['inquiries'] / $chartMaxValue * $plotHeight),
            ]);
        });

        $chartDateLabels = collect([0, (int) floor(($period - 1) / 2), $period - 1])
            ->unique()
            ->map(fn ($index) => [
                'x' => $chartData[$index]['x'],
                'label' => $chartData[$index]['label'],
            ])
            ->values();

        $chartAxisTicks = collect(range(0, 3))
            ->map(fn ($index) => [
                'y' => $chartTopY + ($index * ($chartBottomY - $chartTopY) / 3),
                'value' => (int) round($chartMaxValue * (3 - $index) / 3),
            ]);
        $propertyPoints = $chartData
            ->map(fn ($day) => sprintf('%.2f,%.2f', $day['x'], $day['properties_y']))
            ->implode(' ');
        $inquiryPoints = $chartData
            ->map(fn ($day) => sprintf('%.2f,%.2f', $day['x'], $day['inquiries_y']))
            ->implode(' ');
        $chartHasActivity = $chartData->sum('properties') + $chartData->sum('inquiries') > 0;

        $statusColors = [
            'published' => '#159B78',
            'unpublished' => '#94A3B8',
            'draft' => '#94A3B8',
            'sold' => '#6366F1',
            'rented' => '#2563EB',
            'reserved' => '#D97706',
        ];
        $propertyStatusCounts = Property::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');
        $portfolioTotal = (int) $propertyStatusCounts->sum();
        $portfolioLegend = [];
        $portfolioSegments = [];
        $countedProperties = 0;

        foreach ($propertyStatusCounts as $status => $count) {
            $count = (int) $count;
            $start = $portfolioTotal > 0 ? $countedProperties / $portfolioTotal * 100 : 0;
            $countedProperties += $count;
            $end = $portfolioTotal > 0 ? $countedProperties / $portfolioTotal * 100 : 0;
            $color = $statusColors[$status] ?? '#64748B';

            $portfolioLegend[] = [
                'label' => ucfirst(str_replace('_', ' ', $status)),
                'count' => $count,
                'percentage' => $portfolioTotal > 0 ? (int) round($count / $portfolioTotal * 100) : 0,
                'color' => $color,
            ];
            $portfolioSegments[] = sprintf('%s %.2f%% %.2f%%', $color, $start, $end);
        }

        $portfolioBackground = $portfolioSegments
            ? 'conic-gradient(' . implode(', ', $portfolioSegments) . ')'
            : 'conic-gradient(#E2E8F0 0% 100%)';

        $recentSubmissions = PropertyRequest::latest()->take(5)->get();
        $recentInquiries = Inquiry::with('property')->latest()->take(5)->get();
        $notifications = auth()->user()->notifications()->latest()->get();
        $unreadNotificationsCount = auth()->user()->unreadNotifications()->count();

        return view('admin.dashboard', compact(
            'stats',
            'period',
            'chartData',
            'chartDateLabels',
            'chartAxisTicks',
            'propertyPoints',
            'inquiryPoints',
            'chartHasActivity',
            'chartStartX',
            'chartEndX',
            'chartTopY',
            'chartBottomY',
            'portfolioTotal',
            'portfolioLegend',
            'portfolioBackground',
            'recentSubmissions',
            'recentInquiries',
            'notifications',
            'unreadNotificationsCount'
        ));
    }
}
