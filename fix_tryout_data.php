<?php

use Modules\TryoutOnline\Models\TryoutPackage;
use App\Models\User;

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Assign to Andi Wijaya (ID 3) who is a teacher in School ID 1
$teacherId = 3;

$count = TryoutPackage::whereNull('teacher_id')->update(['teacher_id' => $teacherId]);

echo "Updated $count tryout packages with teacher_id = $teacherId\n";
