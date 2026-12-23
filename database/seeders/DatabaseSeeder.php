<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            ProvinceSeeder::class,
            DistrictSeeder::class,
            DsDivisionSeeder::class,
            AdminUserSeeder::class,
            WebsiteSettingSeeder::class,
            HomepageSectionSeeder::class,
            PropertyFeatureSeeder::class,
        ]);
    }
}
