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
        $stats = [
            'total_properties' => Property::count(),
            'published_properties' => Property::published()->count(),
            'pending_requests' => PropertyRequest::pending()->count(),
            'approved_requests' => PropertyRequest::approved()->count(),
            'rejected_requests' => PropertyRequest::rejected()->count(),
            'featured_properties' => Property::featured()->count(),
            'total_inquiries' => Inquiry::count(),
        ];

        $recentSubmissions = PropertyRequest::latest()->take(5)->get();
        $recentInquiries = Inquiry::with('property')->latest()->take(5)->get();
        $notifications = auth()->user()->notifications()->latest()->get();
        $unreadNotificationsCount = auth()->user()->unreadNotifications()->count();

        return view('admin.dashboard', compact(
            'stats',
            'recentSubmissions',
            'recentInquiries',
            'notifications',
            'unreadNotificationsCount'
        ));
    }
}
