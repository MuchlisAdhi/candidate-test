<?php

namespace Database\Factories;

use App\Models\Supplier;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Supplier>
 */
class SupplierFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->company(),
            'code' => strtoupper($this->faker->bothify('SUP-####-###')),
            'primary_contact' => $this->faker->safeEmail(),
            'location' => $this->faker->city() . ', ' . $this->faker->country(),
            'material_certifications' => $this->faker->randomElement(['SPF No. 1/2', 'D. Fir-L', 'C24']),
            'last_audit_date' => $this->faker->date(),
            'status' => $this->faker->randomElement(['active', 'draft', 'archived']),
        ];
    }
}
