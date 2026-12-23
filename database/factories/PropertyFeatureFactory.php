<?php

namespace Database\Factories;

use App\Models\PropertyFeature;
use Illuminate\Database\Eloquent\Factories\Factory;

class PropertyFeatureFactory extends Factory
{
    protected $model = PropertyFeature::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->unique()->randomElement([
                'Parking', 'Garden', 'Swimming Pool', 'Air Conditioning', 'Security',
                'Balcony', 'Terrace', 'Furnished', 'Internet', 'Power Backup',
            ]),
        ];
    }
}
