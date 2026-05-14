<?php

namespace Database\Factories;

use App\Models\Supplier;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\CltLayup>
 */
class CltLayupFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'supplier_id' => Supplier::factory(),
            'code' => 'L-' . $this->faker->numerify('###-') . strtoupper($this->faker->randomLetter()),
            'name' => $this->faker->randomElement(['Standard 3-Ply Wall', 'Heavy Floor Panel', 'Custom Span Beam']),
            'description' => $this->faker->sentence(),
            'thickness' => $this->faker->randomElement([105, 140, 175]),
            'ply_count' => $this->faker->randomElement([3, 5, 7]),
            'species_grade' => $this->faker->randomElement(['Spruce / No. 2', 'Pine / No. 1', 'Spruce / Select']),
            'revision' => 'Rev ' . $this->faker->numberBetween(1, 4),
            'status' => $this->faker->randomElement(['active', 'draft', 'archived']),
        ];
    }
}
