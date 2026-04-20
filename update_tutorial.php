<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Modules\Tutorial\Models\Tutorial;

$t = Tutorial::find(5);
if ($t) {
    if ($t->update(['teacher_id' => 3])) {
        echo "Successfully updated tutorial ID 5 to Teacher ID 3\n";
    } else {
        echo "Failed to update tutorial ID 5\n";
    }
} else {
    echo "Tutorial ID 5 not found\n";
}
