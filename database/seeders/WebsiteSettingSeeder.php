<?php

namespace Database\Seeders;

use App\Models\WebsiteSetting;
use Illuminate\Database\Seeder;

class WebsiteSettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            'website_name' => 'LankaRealty',
            'primary_color' => '#142B45',
            'secondary_color' => '#159B78',
            'contact_phone' => '+94770000000',
            'whatsapp_number' => '+94770000000',
            'contact_email' => 'info@LankaRealty.com',
            'address' => 'Colombo, Sri Lanka',
            'facebook_link' => '#',
            'twitter_link' => '#',
            'instagram_link' => '#',
            'linkedin_link' => '#',
            'footer_description' => 'Your trusted partner for real estate in Sri Lanka.',
            'copyright_text' => '&copy; 2026 LankaRealty. All rights reserved.',
        ];

        foreach ($settings as $key => $value) {
            WebsiteSetting::updateOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}
