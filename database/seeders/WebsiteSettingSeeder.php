<?php

namespace Database\Seeders;

use App\Models\WebsiteSetting;
use Illuminate\Database\Seeder;

class WebsiteSettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            'website_name' => ['LankaRealty', 'general'],
            'primary_color' => ['#142B45', 'colors'],
            'secondary_color' => ['#159B78', 'colors'],
            'contact_phone' => ['+94770000000', 'contact'],
            'whatsapp_number' => ['+94770000000', 'contact'],
            'contact_email' => ['info@LankaRealty.com', 'contact'],
            'address' => ['Colombo, Sri Lanka', 'contact'],
            'facebook_link' => ['#', 'social'],
            'twitter_link' => ['#', 'social'],
            'instagram_link' => ['#', 'social'],
            'linkedin_link' => ['#', 'social'],
            'footer_description' => ['Your trusted partner for real estate in Sri Lanka.', 'footer'],
            'copyright_text' => ['&copy; 2026 LankaRealty. All rights reserved.', 'footer'],
            'ad_slideshow_duration' => ['5', 'advertisements'],
            'ad_slideshow_autoplay' => ['true', 'advertisements'],
        ];

        foreach ($settings as $key => [$value, $group]) {
            WebsiteSetting::updateOrCreate(
                ['key' => $key],
                ['value' => $value, 'group' => $group]
            );
        }
    }
}
