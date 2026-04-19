<?php

namespace Modules\TryoutOnline\Database\Factories;

use Modules\TryoutOnline\Models\TryoutRanking;
use Modules\TryoutOnline\Models\TryoutPackage;
use Modules\TryoutOnline\Models\User;
use Modules\TryoutOnline\Models\TryoutUserTryout;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\TryoutRanking>
 */
class TryoutRankingFactory extends Factory
{
    protected $model = TryoutRanking::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $completedAt = fake()->dateTimeBetween('-1 month', 'now');
        
        return [
            'tryout_package_id' => TryoutPackage::factory(),
            'user_id' => User::factory(),
            'tryout_user_tryout_id' => TryoutUserTryout::factory(),
            'rank' => fake()->numberBetween(1, 100),
            'total_score' => fake()->randomFloat(2, 0, 100),
            'completion_time_minutes' => fake()->numberBetween(30, 180),
            'completed_at' => $completedAt,
        ];
    }
}