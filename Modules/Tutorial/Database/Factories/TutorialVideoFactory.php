<?php

namespace Modules\Tutorial\Database\Factories;

use Modules\Tutorial\Models\TutorialVideo;
use Modules\Tutorial\Models\Tutorial;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\TutorialVideo>
 */
class TutorialVideoFactory extends Factory
{
    protected $model = TutorialVideo::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'tutorial_id' => Tutorial::factory(),
            'name' => fake()->sentence(4),
            'link' => '<iframe width="560" height="315" src="https://www.youtube.com/embed/mzHXzXQotic?si=aEh-iGfV_D31Vbcr" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>',
            'description' => fake()->paragraphs(2, true),
        ];
    }
}
