<?php

namespace Modules\TryoutOnline\Database\Factories;

use App\Models\TryoutPackage;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\TryoutPackage>
 */
class TryoutPackageFactory extends Factory
{
    protected $model = TryoutPackage::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(4),
            'description' => fake()->paragraph(3),
            'duration_minutes' => fake()->numberBetween(60, 180),
            'passing_grade' => fake()->numberBetween(60, 80),
            'is_active' => fake()->boolean(80),
        ];
    }

    /**
     * Indicate that the tryout package is active.
     */
    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => true,
        ]);
    }

    /**
     * Indicate that the tryout package is inactive.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}