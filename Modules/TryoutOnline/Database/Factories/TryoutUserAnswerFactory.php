<?php

namespace Modules\TryoutOnline\Database\Factories;

use App\Models\TryoutUserAnswer;
use Modules\TryoutOnline\Models\TryoutUserTryout;
use Modules\TryoutOnline\Models\TryoutQuestion;
use Modules\TryoutOnline\Models\TryoutQuestionOption;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\TryoutUserAnswer>
 */
class TryoutUserAnswerFactory extends Factory
{
    protected $model = TryoutUserAnswer::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $isCorrect = fake()->boolean(60);
        
        return [
            'tryout_user_tryout_id' => TryoutUserTryout::factory(),
            'tryout_question_id' => TryoutQuestion::factory(),
            'tryout_question_option_id' => TryoutQuestionOption::factory(),
            'answer_text' => null,
            'is_correct' => $isCorrect,
            'points_earned' => $isCorrect ? fake()->numberBetween(1, 10) : 0,
            'answered_at' => fake()->dateTimeBetween('-1 hour', 'now'),
        ];
    }

    /**
     * Indicate that the answer is for an essay question.
     */
    public function essay(): static
    {
        return $this->state(fn (array $attributes) => [
            'tryout_question_option_id' => null,
            'answer_text' => fake()->paragraph(),
        ]);
    }
}