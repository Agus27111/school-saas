<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Modules\Tutorial\Models\TutorialVideoView;

$u = User::whereHas('student', fn($q) => $q->where('nis', 'NIS1001'))->first();
echo "User ID: " . ($u ? $u->id : 'Not found') . "\n";
if ($u) {
    echo "User Name: " . $u->name . "\n";
    $views = TutorialVideoView::where('user_id', $u->id)->get();
    echo "Total Views Recorded: " . $views->count() . "\n";
    foreach ($views as $v) {
        $tutorial = $v->video?->tutorial;
        echo "Video ID: {$v->tutorial_video_id} | Completed: {$v->is_completed} | Tutorial: " . ($tutorial ? $tutorial->name : 'N/A') . " | Teacher ID: " . ($tutorial ? $tutorial->teacher_id : 'N/A') . " | Teacher Name: " . ($tutorial?->teacher?->name ?? 'N/A') . "\n";
    }
}

// Also let's check who is the logged in teacher in the context of the user's request
// But we can't know Auth::user() here easily without knowing what user they are logged in as.
echo "Listing all teachers:\n";
foreach(User::role('teacher')->get() as $t) {
    echo "Teacher ID: {$t->id} | Name: {$t->name}\n";
}
