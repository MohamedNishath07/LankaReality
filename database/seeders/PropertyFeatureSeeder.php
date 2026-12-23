<?php

namespace Database\Seeders;

use App\Models\PropertyFeature;
use Illuminate\Database\Seeder;

class PropertyFeatureSeeder extends Seeder
{
    public function run(): void
    {
        $features = [
            'Parking', 'Garden', 'Swimming Pool', 'Air Conditioning', 'Security',
            'Balcony', 'Terrace', 'Furnished', 'Internet', 'Power Backup',
            'Water Supply', 'Playground', 'Gym', '24/7 Reception',
        ];

        foreach ($features as $feature) {
            PropertyFeature::create(['name' => $feature]);
        }
    }
}
