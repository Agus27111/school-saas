<?php

namespace Modules\Tutorial\Database\Seeders;

use Modules\Tutorial\Models\Tutorial;
use Modules\Tutorial\Models\TutorialVideo;
use Illuminate\Database\Seeder;

class TutorialSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tutorials = [
            'Laravel Fundamentals',
            'Advanced PHP Techniques',
            'Web Development Best Practices'
        ];

        foreach ($tutorials as $tutorialName) {
            $tutorial = Tutorial::create([
                'name' => $tutorialName
            ]);

            // Membuat 5 video untuk setiap tutorial
            for ($i = 1; $i <= 5; $i++) {
                TutorialVideo::create([
                    'tutorial_id' => $tutorial->id,
                    'name' => $tutorialName . ' - Video ' . $i,
                    'link' => '<iframe width="560" height="315" src="https://www.youtube.com/embed/mzHXzXQotic?si=aEh-iGfV_D31Vbcr" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>',
                    'description' => '<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer nec odio. Praesent libero.</p><p>Sed cursus ante dapibus diam. Sed nisi. Nulla quis sem at nibh elementum imperdiet.</p>',
                ]);
            }
        }
    }
}
