<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\WebsiteSetting;
use App\Support\SiteContent;

class PageController extends Controller
{
    private function pageSettings(): array
    {
        $settings = WebsiteSetting::allSettings();
        foreach (SiteContent::fields('pages') as $key => $field) {
            if ($key !== 'about_image') {
                $settings[$key] = str_replace('{site}', $settings['website_name'] ?? 'LankaRealty', $settings[$key]);
            }
        }

        return $settings;
    }

    public function about()
    {
        $settings = $this->pageSettings();

        return view('pages.about', compact('settings'));
    }

    public function contact()
    {
        $settings = $this->pageSettings();

        return view('pages.contact', compact('settings'));
    }
}
