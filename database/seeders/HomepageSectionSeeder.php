<?php

namespace Database\Seeders;

use App\Models\HomepageSection;
use Illuminate\Database\Seeder;

class HomepageSectionSeeder extends Seeder
{
    public function run(): void
    {
        $sections = [
            ['name' => 'hero', 'title' => 'Find Your Dream Property in Sri Lanka', 'description' => 'Premium properties for sale and rent across the island.', 'is_visible' => true, 'sort_order' => 1],
            ['name' => 'search', 'title' => 'Search Properties', 'description' => 'Find properties by location, price, and type.', 'is_visible' => true, 'sort_order' => 2],
            ['name' => 'featured', 'title' => 'Featured Properties', 'description' => 'Handpicked premium listings.', 'is_visible' => true, 'sort_order' => 3],
            ['name' => 'latest', 'title' => 'Latest Properties', 'description' => 'Recently added listings.', 'is_visible' => true, 'sort_order' => 4],
            ['name' => 'categories', 'title' => 'Property Categories', 'description' => 'Browse by property type.', 'is_visible' => true, 'sort_order' => 5],
            ['name' => 'locations', 'title' => 'Popular Locations', 'description' => 'Top areas in Sri Lanka.', 'is_visible' => true, 'sort_order' => 6],
            ['name' => 'why', 'title' => 'Why Choose Us', 'description' => 'Trusted real estate services.', 'is_visible' => true, 'sort_order' => 7],
            ['name' => 'cta', 'title' => 'List Your Property', 'description' => 'Submit your property advertisement today.', 'is_visible' => true, 'sort_order' => 8],
            ['name' => 'contact', 'title' => 'Contact Us', 'description' => 'Get in touch with our team.', 'is_visible' => true, 'sort_order' => 9],
        ];

        foreach ($sections as $section) {
            HomepageSection::updateOrCreate(['name' => $section['name']], $section);
        }
    }
}
