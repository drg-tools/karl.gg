<?php

namespace Database\Factories;

use App\Models\Perk;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Perk>
 */
class PerkFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->words(2, true),
            'type' => Perk::PASSIVE,
            'description' => fake()->sentence(),
            'icon' => 'born-ready',
        ];
    }

    public function active(): static
    {
        return $this->state(['type' => Perk::ACTIVE]);
    }
}
