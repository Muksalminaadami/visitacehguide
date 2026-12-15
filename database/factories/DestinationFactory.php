<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Destination;
use App\Models\Regency;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Destination>
 */
class DestinationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->words(3, true);

        return [
            'regency_id' => Regency::factory(),
            'category_id' => Category::factory(),
            'name' => Str::title($name),
            'slug' => Str::slug($name),
            'description' => fake()->paragraph(),
            'address' => fake()->address(),
            'ticket_price' => 'Gratis',
            'opening_hours' => '08.00 - 18.00 WIB',
            'road_access' => fake()->sentence(),
            'facilities' => [
                'musala' => true,
                'toilet' => true,
                'parking' => true,
                'car_access' => true,
                'kid_friendly' => true,
                'notes' => fake()->sentence(),
            ],
            'local_rules' => fake()->sentence(),
            'transport_guide' => fake()->sentence(),
            'latitude' => fake()->latitude(3.5, 5.9),
            'longitude' => fake()->longitude(95.1, 97.5),
            'image' => 'destinations/placeholder.jpg',
        ];
    }
}
