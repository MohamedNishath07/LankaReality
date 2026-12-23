<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\WebsiteSetting;

class PageController extends Controller
{
    public function about()
    {
        $settings = WebsiteSetting::allSettings();
        return view('pages.about', compact('settings'));
    }

    public function contact()
    {
        $settings = WebsiteSetting::allSettings();
        return view('pages.contact', compact('settings'));
    }
}
