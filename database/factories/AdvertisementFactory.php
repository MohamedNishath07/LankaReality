<?php

namespace Database\Factories;

use App\Models\Advertisement;
use Illuminate\Database\Eloquent\Factories\Factory;

class AdvertisementFactory extends Factory
{
    protected $model = Advertisement::class;

    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(4),
            'description' => $this->faker->sentence,
            'button_text' => 'Learn More',
            'destination_link' => $this->faker->url,
            'image_path' => 'ads/' . $this->faker->imageUrl(800, 400, 'real-estate', true),
            'is_active' => $this->faker->boolean(80),
            'sort_order' => $this->faker->numberBetween(0, 10),
            'duration' => 5000,
        ];
    }
}
