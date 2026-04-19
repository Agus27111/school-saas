<?php

namespace Modules\TryoutOnline\Database\Factories;

use Modules\TryoutOnline\Models\TryoutQuestion;
use Modules\TryoutOnline\Models\TryoutPackage;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\TryoutQuestion>
 */
class TryoutQuestionFactory extends Factory
{
    protected $model = TryoutQuestion::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'tryout_package_id' => TryoutPackage::factory(),
            'question_text' => fake()->sentence() . '?',
            'question_type' => fake()->randomElement(['multiple_choice', 'essay']),
            'order_number' => fake()->numberBetween(1, 50),
            'points' => fake()->numberBetween(1, 10),
        ];
    }

    /**
     * Indicate that the question is multiple choice.
     */
    public function multipleChoice(): static
    {
        return $this->state(fn (array $attributes) => [
            'question_type' => 'multiple_choice',
        ]);
    }

    /**
     * Indicate that the question is essay.
     */
    public function essay(): static
    {
        return $this->state(fn (array $attributes) => [
            'question_type' => 'essay',
        ]);
    }
}