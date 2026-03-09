<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Dish>
 */
class DishFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->sentence(3),
            'description' => $this->faker->paragraph(),
            'category' => $this->faker->randomElement(['Leves', 'Előétel', 'Főétel', 'Desszert', 'Ital', 'Saláta', 'Tészta', 'Pizza', 'Grill', 'Vegetáriánus', 'Vegan', 'Gluténmentes']),
            'price' => $this->faker->randomFloat(2, 5, 50),
        ];


    }
}
