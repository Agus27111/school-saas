<?php

namespace Modules\TryoutOnline\Database\Factories;

use Modules\TryoutOnline\Models\TryoutUserTryout;
use Modules\TryoutOnline\Models\User;
use Modules\TryoutOnline\Models\TryoutPackage;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\TryoutUserTryout>
 */
class TryoutUserTryoutFactory extends Factory
{
    protected $model = TryoutUserTryout::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $startedAt = fake()->dateTimeBetween('-1 month', 'now');
        $finishedAt = fake()->boolean(70) ? fake()->dateTimeBetween($startedAt, 'now') : null;
        
        return [
            'user_id' => User::factory(),
            'tryout_package_id' => TryoutPackage::factory(),
            'started_at' => $startedAt,
            'finished_at' => $finishedAt,
            'total_score' => $finishedAt ? fake()->randomFloat(2, 0, 100) : null,
            'status' => $finishedAt ? 'completed' : fake()->randomElement(['in_progress', 'abandoned']),
        ];
    }

    /**
     * Indicate that the tryout is completed.
     */
    public function completed(): static
    {
        return $this->state(function (array $attributes) {
            $finishedAt = fake()->dateTimeBetween($attributes['started_at'], 'now');
            return [
                'finished_at' => $finishedAt,
                'total_score' => fake()->randomFloat(2, 0, 100),
                'status' => 'completed',
            ];
        });
    }

    /**
     * Indicate that the tryout is in progress.
     */
    public function inProgress(): static
    {
        return $this->state(fn (array $attributes) => [
            'finished_at' => null,
            'total_score' => null,
            'status' => 'in_progress',
        ]);
    }
}