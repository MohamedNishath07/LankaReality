<?php

namespace Database\Seeders;

use App\Models\Province;
use Illuminate\Database\Seeder;

class ProvinceSeeder extends Seeder
{
    public function run(): void
    {
        $provinces = [
            ['name' => 'Western', 'code' => 'WE'],
            ['name' => 'Central', 'code' => 'CE'],
            ['name' => 'Southern', 'code' => 'SO'],
            ['name' => 'Northern', 'code' => 'NO'],
            ['name' => 'Eastern', 'code' => 'EA'],
            ['name' => 'North Western', 'code' => 'NW'],
            ['name' => 'North Central', 'code' => 'NC'],
            ['name' => 'Uva', 'code' => 'UV'],
            ['name' => 'Sabaragamuwa', 'code' => 'SA'],
        ];

        foreach ($provinces as $province) {
            Province::create($province);
        }
    }
}
