<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Modules\Tutorial\Models\Tutorial;
use Modules\Tutorial\Models\TutorialVideo;
use Modules\Tutorial\Models\TutorialVideoView;

echo "--- TUTORIALS ---\n";
foreach(Tutorial::all() as $t) {
    echo "ID: {$t->id} | Name: {$t->name} | Teacher ID: {$t->teacher_id}\n";
}

echo "\n--- VIDEOS ---\n";
foreach(TutorialVideo::all() as $v) {
    echo "ID: {$v->id} | Tutorial ID: {$v->tutorial_id} | Name: {$v->name}\n";
}

echo "\n--- VIEWS FOR NIS1001 (User 8) ---\n";
foreach(TutorialVideoView::where('user_id', 8)->get() as $vw) {
    $video = $vw->video;
    $tutorial = $video?->tutorial;
    echo "View ID: {$vw->id} | Video ID: {$vw->tutorial_video_id} | Tutorial ID: " . ($video ? $video->tutorial_id : 'N/A') . " | Teacher ID: " . ($tutorial ? $tutorial->teacher_id : 'N/A') . " | Completed: {$vw->is_completed}\n";
}
