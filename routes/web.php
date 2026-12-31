<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\PropertyController;
use App\Http\Controllers\Public\PropertyRequestController;
use App\Http\Controllers\Public\InquiryController;
use App\Http\Controllers\Public\PageController;
use App\Http\Controllers\Admin\LoginController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PropertyController as AdminPropertyController;
use App\Http\Controllers\Admin\PropertyRequestController as AdminPropertyRequestController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\HomepageController;
use App\Http\Controllers\Admin\LocationController;
use App\Http\Controllers\Admin\InquiryController as AdminInquiryController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\NotificationController as AdminNotificationController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/properties', [PropertyController::class, 'index'])->name('properties.index');
Route::get('/property/{property:slug}', [PropertyController::class, 'show'])->name('properties.show');

Route::get('/add-property', [PropertyRequestController::class, 'create'])->name('property-requests.create');
Route::post('/add-property', [PropertyRequestController::class, 'store'])->name('property-requests.store');

Route::post('/property/{property}/inquiry', [InquiryController::class, 'store'])->name('inquiries.store');

Route::get('/about', [PageController::class, 'about'])->name('pages.about');
Route::get('/contact', [PageController::class, 'contact'])->name('pages.contact');

Route::post('/contact', [InquiryController::class, 'contact'])->middleware('throttle:5,1')->name('pages.contact.store');

Route::get('/api/districts/{province}', function ($provinceId) {
    return \App\Models\District::where('province_id', $provinceId)->orderBy('name')->get(['id', 'name']);
});

Route::get('/sitemap.xml', function () {
    $properties = \App\Models\Property::where('status', 'published')->get();
    return response()->view('sitemap', compact('properties'))->header('Content-Type', 'text/xml');
})->name('sitemap');

Route::get('/robots.txt', function () {
    return response("User-agent: *\nAllow: /\nSitemap: " . url('/sitemap.xml') . "\n", 200)->header('Content-Type', 'text/plain');
});

// Admin routes
Route::prefix('admin')->name('admin.')->group(function () {
    // Auth routes (no middleware)
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'authenticate'])->name('login.post');
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // Protected routes
    Route::middleware('admin')->group(function () {
        Route::get('/dashboard', [DashboardController::class, '__invoke'])->name('dashboard');
        Route::post('/notifications/{notification}/open', [AdminNotificationController::class, 'open'])->name('notifications.open');

        // Property Management
        Route::resource('properties', AdminPropertyController::class);
        Route::post('/properties/{property}/publish', [AdminPropertyController::class, 'publish'])->name('properties.publish');
        Route::post('/properties/{property}/unpublish', [AdminPropertyController::class, 'unpublish'])->name('properties.unpublish');
        Route::post('/properties/{property}/toggle-featured', [AdminPropertyController::class, 'toggleFeatured'])->name('properties.toggle-featured');
        Route::post('/properties/{property}/mark-sold', [AdminPropertyController::class, 'markSold'])->name('properties.mark-sold');
        Route::post('/properties/{property}/mark-rented', [AdminPropertyController::class, 'markRented'])->name('properties.mark-rented');
        Route::delete('/property-images/{image}', [AdminPropertyController::class, 'destroyImage'])->name('property-images.destroy');

        // Property Requests (Submission Approval)
        Route::get('/property-requests', [AdminPropertyRequestController::class, 'index'])->name('property-requests.index');
        Route::get('/property-requests/{propertyRequest}', [AdminPropertyRequestController::class, 'show'])->name('property-requests.show');
        Route::get('/property-requests/{propertyRequest}/edit', [AdminPropertyRequestController::class, 'edit'])->name('property-requests.edit');
        Route::put('/property-requests/{propertyRequest}', [AdminPropertyRequestController::class, 'update'])->name('property-requests.update');
        Route::post('/property-requests/{propertyRequest}/approve', [AdminPropertyRequestController::class, 'approve'])->name('property-requests.approve');
        Route::post('/property-requests/{propertyRequest}/reject', [AdminPropertyRequestController::class, 'reject'])->name('property-requests.reject');
        Route::delete('/property-requests/{propertyRequest}', [AdminPropertyRequestController::class, 'destroy'])->name('property-requests.destroy');


        // Homepage Management
        Route::get('/homepage', [HomepageController::class, 'index'])->name('homepage.index');
        Route::put('/homepage', [HomepageController::class, 'update'])->name('homepage.update');

        Route::get('/pages', [SettingController::class, 'pages'])->name('pages.index');
        Route::put('/pages', [SettingController::class, 'updatePages'])->name('pages.update');

        // Website Settings
        Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
        Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');

        // Customer Messages (Inquiries)
        Route::get('/inquiries', [AdminInquiryController::class, 'index'])->name('inquiries.index');
        Route::get('/inquiries/{inquiry}', [AdminInquiryController::class, 'show'])->name('inquiries.show');
        Route::patch('/inquiries/{inquiry}/unread', [AdminInquiryController::class, 'unread'])->name('inquiries.unread');
        Route::delete('/inquiries/{inquiry}', [AdminInquiryController::class, 'destroy'])->name('inquiries.destroy');

        // Location Management
        Route::get('/locations', [LocationController::class, 'index'])->name('locations.index');
        Route::post('/locations/provinces', [LocationController::class, 'storeProvince'])->name('locations.provinces.store');
        Route::post('/locations/districts', [LocationController::class, 'storeDistrict'])->name('locations.districts.store');
        Route::post('/locations/cities', [LocationController::class, 'storeCity'])->name('locations.cities.store');
        Route::delete('/locations/provinces/{province}', [LocationController::class, 'destroyProvince'])->name('locations.provinces.destroy');
        Route::delete('/locations/districts/{district}', [LocationController::class, 'destroyDistrict'])->name('locations.districts.destroy');
        Route::delete('/locations/cities/{city}', [LocationController::class, 'destroyCity'])->name('locations.cities.destroy');

        // Admin Profile
        Route::get('/profile', [ProfileController::class, 'show'])->name('profile');
        Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.updatePassword');
    });
});


