<?php

namespace Modules\Tutorial\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Tutorial\Models\Tutorial;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Tutorial>
 */
class TutorialFactory extends Factory
{
    protected $model = Tutorial::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->sentence(3),
        ];
    }
}