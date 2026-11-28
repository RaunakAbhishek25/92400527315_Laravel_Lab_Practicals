<?php

namespace Database\Factories;

use App\Models\Garden;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Garden>
 */
class GardenFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Garden::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->randomElement([
                'Rosewood Botanical Haven',
                'Emerald Valley Conservatory',
                'Whispering Pines Arboretum',
                'Sunnyvale Herbal Sanctuary',
                'Lotus Blossom Zen Garden',
                'Highland Orchid Meadow',
                'Riverside Fern Grove',
                'Starlight Succulent Terrace',
                'Golden Oak Woodland Reserve',
                'Cedar Ridge Alpine Grounds'
            ]),
            'location' => fake()->city() . ', ' . fake()->state(),
            'size' => fake()->randomFloat(2, 0.5, 50.0),
            'description' => fake()->paragraph(3),
            'status' => fake()->randomElement(['active', 'active', 'active', 'inactive']),
            'image' => null, // seeded records fall back to botanical SVG pattern
        ];
    }
}
