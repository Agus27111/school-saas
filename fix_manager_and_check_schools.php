<?php

use App\Models\User;
use App\Models\School;

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "--- Schools List ---" . PHP_EOL;
foreach(School::all() as $school) {
    echo "ID: {$school->id}, Name: {$school->name}" . PHP_EOL;
}

$email = 'manager@smp4.com';
$user = User::where('email', $email)->first();

if ($user) {
    echo "--- User Fix ---" . PHP_EOL;
    echo "Updating user '{$email}'..." . PHP_EOL;
    $user->password = 'password'; // Will be hashed by model cast
    $user->is_active = true;
    $user->save();
    
    echo "Password reset to 'password'" . PHP_EOL;
    echo "User is_active set to true" . PHP_EOL;
    echo "User school_id: " . $user->school_id . PHP_EOL;
} else {
    echo "User not found: " . $email . PHP_EOL;
}
