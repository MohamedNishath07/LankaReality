<?php

namespace Database\Factories;

use App\Models\Property;
use App\Models\PropertyImage;
use Illuminate\Database\Eloquent\Factories\Factory;

class PropertyImageFactory extends Factory
{
    protected $model = PropertyImage::class;

    public function definition(): array
    {
        return [
            'property_id' => Property::factory(),
            'image_path' => 'properties/' . $this->faker->imageUrl(640, 480, 'real-estate', true),
            'is_main' => $this->faker->boolean(10),
            'sort_order' => $this->faker->numberBetween(0, 10),
        ];
    }
}
