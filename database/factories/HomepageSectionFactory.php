<?php

namespace Database\Factories;

use App\Models\HomepageSection;
use Illuminate\Database\Eloquent\Factories\Factory;

class HomepageSectionFactory extends Factory
{
    protected $model = HomepageSection::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->unique()->slug,
            'title' => $this->faker->sentence(3),
            'description' => $this->faker->sentence,
            'is_visible' => true,
            'sort_order' => $this->faker->numberBetween(0, 20),
        ];
    }
}
