<?php

namespace Database\Factories;

use App\Models\CltLayup;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\CltLayer>
 */
class CltLayerFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'layup_id' => CltLayup::factory(),
            'layer_order' => $this->faker->numberBetween(1, 7),
            'thickness' => $this->faker->randomElement([20, 30, 35, 40]),
            'width' => $this->faker->randomElement([1200, 1500]),
            'angle' => $this->faker->randomElement([0, 90]),
            'grade' => $this->faker->randomElement(['C16', 'C24']),
            'species' => $this->faker->randomElement(['Spruce', 'Pine']),
        ];
    }
}
