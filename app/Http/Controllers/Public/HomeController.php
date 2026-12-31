<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\HomepageSection;
use App\Models\Property;
use App\Models\Province;
use App\Models\WebsiteSetting;

class HomeController extends Controller
{
    public function index()
    {
        $settings = WebsiteSetting::allSettings();
        $slides = WebsiteSetting::slideshow();

        $sections = HomepageSection::visible()->get();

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

        $provinces = Province::with('districts')->get();

        return view('home.index', compact(
            'settings',
            'slides',
            'sections',
            'featuredProperties',
            'latestProperties',
            'provinces'
        ));
    }
}
