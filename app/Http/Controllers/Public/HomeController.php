<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Advertisement;
use App\Models\HomepageSection;
use App\Models\Property;
use App\Models\Province;

class HomeController extends Controller
{
    public function index()
    {
        $settings = \App\Models\WebsiteSetting::allSettings();

        $ads = Advertisement::active()->get();

        $featuredProperties = Property::published()
            ->featured()
            ->with(['images', 'province', 'district'])
            ->latest()
            ->take(8)
            ->get();

        $latestProperties = Property::published()
            ->with(['images', 'province', 'district'])
            ->latest()
            ->take(8)
            ->get();

        $sections = HomepageSection::visible()->get();

        $provinces = Province::with('districts')->get();

        return view('home.index', compact(
            'settings',
            'ads',
            'featuredProperties',
            'latestProperties',
            'sections',
            'provinces'
        ));
    }
}
