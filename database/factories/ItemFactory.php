<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->word(),
            'qty' => $this->faker->numberBetween(1, 100),
            'price' => $this->faker->numberBetween(100000, 10000000),
        ];
    }
}
