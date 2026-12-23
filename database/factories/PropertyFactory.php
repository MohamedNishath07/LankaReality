<?php

namespace Database\Factories;

use App\Models\District;
use App\Models\Property;
use App\Models\Province;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class PropertyFactory extends Factory
{
    protected $model = Property::class;

    public function definition(): array
    {
        $category = $this->faker->randomElement(['land', 'house', 'apartment', 'commercial', 'other']);
        $purpose = $this->faker->randomElement(['sale', 'rent']);
        $price = $this->faker->numberBetween(5000000, 150000000);

        return [
            'user_id' => User::factory(),
            'reference_number' => 'PR-' . strtoupper($this->faker->unique()->lexify('????')),
            'title' => $this->faker->sentence(4),
            'slug' => Str::slug($this->faker->sentence(3)) . '-' . $this->faker->unique()->numberBetween(100, 999),
            'category' => $category,
            'purpose' => $purpose,
            'price' => $price,
            'description' => $this->faker->paragraph,
            'province_id' => Province::factory(),
            'district_id' => District::factory(),
            'city' => $this->faker->city,
            'address' => $this->faker->address,
            'google_maps_location' => $this->faker->optional()->url,
            'land_size' => $this->faker->randomFloat(2, 100, 5000),
            'building_size' => $this->faker->optional()->randomFloat(2, 500, 5000),
            'bedrooms' => $this->faker->optional()->numberBetween(1, 5),
            'bathrooms' => $this->faker->optional()->numberBetween(1, 4),
            'features' => $this->faker->randomElements(['Parking', 'Garden', 'Pool', 'Security', 'AC'], 2),
            'is_published' => $this->faker->boolean(80),
            'is_featured' => $this->faker->boolean(20),
            'status' => 'published',
            'admin_notes' => null,
        ];
    }
}
