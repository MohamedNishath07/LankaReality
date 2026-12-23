<?php

namespace Database\Seeders;

use App\Models\District;
use App\Models\Province;
use Illuminate\Database\Seeder;

class DistrictSeeder extends Seeder
{
    public function run(): void
    {
        $districts = [
            'Western' => ['Colombo', 'Gampaha', 'Kalutara'],
            'Central' => ['Kandy', 'Matale', 'Nuwara Eliya'],
            'Southern' => ['Galle', 'Matara', 'Hambantota'],
            'Northern' => ['Jaffna', 'Kilinochchi', 'Mannar', 'Mullaitivu', 'Vavuniya'],
            'Eastern' => ['Trincomalee', 'Batticaloa', 'Ampara'],
            'North Western' => ['Kurunegala', 'Puttalam'],
            'North Central' => ['Anuradhapura', 'Polonnaruwa'],
            'Uva' => ['Badulla', 'Monaragala'],
            'Sabaragamuwa' => ['Ratnapura', 'Kegalle'],
        ];

        foreach ($districts as $provinceName => $districtNames) {
            $province = Province::where('name', $provinceName)->first();
            if (! $province) {
                continue;
            }

            foreach ($districtNames as $districtName) {
                District::create([
                    'province_id' => $province->id,
                    'name' => $districtName,
                ]);
            }
        }
    }
}
