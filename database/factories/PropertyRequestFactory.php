<?php

namespace Database\Factories;

use App\Models\PropertyRequest;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class PropertyRequestFactory extends Factory
{
    protected $model = PropertyRequest::class;

    public function definition(): array
    {
        $category = $this->faker->randomElement(['land', 'house', 'apartment', 'commercial', 'other']);
        $purpose = $this->faker->randomElement(['sale', 'rent']);
        $price = $this->faker->numberBetween(5000000, 150000000);

        return [
            'reference_number' => 'RQ-' . strtoupper($this->faker->unique()->lexify('????')),
            'seller_name' => $this->faker->name,
            'seller_email' => $this->faker->unique()->safeEmail,
            'seller_phone' => $this->faker->phoneNumber,
            'seller_whatsapp' => $this->faker->optional()->phoneNumber,
            'property_title' => $this->faker->sentence(4),
            'category' => $category,
            'purpose' => $purpose,
            'price' => $price,
            'description' => $this->faker->paragraph,
            'additional_features' => $this->faker->optional()->sentence,
            'province_id' => null,
            'district_id' => null,
            'city' => $this->faker->city,
            'address' => $this->faker->address,
            'google_maps_location' => $this->faker->optional()->url,
            'land_size' => $this->faker->optional()->randomFloat(2, 100, 5000),
            'building_size' => $this->faker->optional()->randomFloat(2, 500, 5000),
            'bedrooms' => $this->faker->optional()->numberBetween(1, 5),
            'bathrooms' => $this->faker->optional()->numberBetween(1, 4),
            'status' => 'pending',
            'admin_notes' => null,
            'property_id' => null,
        ];
    }
}
