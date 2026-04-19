<?php

use App\Models\User;

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$email = 'manager@smp4.com';
$user = User::where('email', $email)->first();

if ($user) {
    echo "User found: " . $user->name . PHP_EOL;
    echo "ID: " . $user->id . PHP_EOL;
    echo "Roles: " . $user->roles->pluck('name')->implode(', ') . PHP_EOL;
    echo "School ID: " . $user->school_id . PHP_EOL;
    echo "Password Hashed: " . (strlen($user->password) > 0 ? 'Yes' : 'No') . PHP_EOL;
} else {
    echo "User not found: " . $email . PHP_EOL;
}
