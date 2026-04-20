<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;

$students = User::role('student')->take(5)->get(['name', 'email']);
foreach ($students as $student) {
    echo "Name: {$student->name} | Email: {$student->email}\n";
}
