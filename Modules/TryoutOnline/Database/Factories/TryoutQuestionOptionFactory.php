<?php

namespace Modules\TryoutOnline\Database\Factories;

use Modules\TryoutOnline\Models\TryoutQuestionOption;
use Modules\TryoutOnline\Models\TryoutQuestion;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\TryoutQuestionOption>
 */
class TryoutQuestionOptionFactory extends Factory
{
    protected $model = TryoutQuestionOption::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'tryout_question_id' => TryoutQuestion::factory(),
            'option_text' => fake()->sentence(3),
            'is_correct' => false,
            'order_number' => fake()->numberBetween(1, 4),
        ];
    }

    /**
     * Indicate that the option is correct.
     */
    public function correct(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_correct' => true,
        ]);
    }
}