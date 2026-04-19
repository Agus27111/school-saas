<?php

use App\Models\User;
use Spatie\Permission\Models\Role;

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$email = 'manager@smp4.com';
$user = User::where('email', $email)->first();

if ($user) {
    echo "--- User Details ---" . PHP_EOL;
    echo "Name: " . $user->name . PHP_EOL;
    echo "Email: " . $user->email . PHP_EOL;
    echo "Is Active: " . ($user->is_active ? 'Yes' : 'No') . PHP_EOL;
    echo "School ID: " . ($user->school_id ?? 'NULL') . PHP_EOL;
    
    echo "--- Roles & Guards ---" . PHP_EOL;
    foreach($user->roles as $role) {
        echo "Role: {$role->name}, Guard: {$role->guard_name}" . PHP_EOL;
    }
    
    echo "--- Panel Access Test ---" . PHP_EOL;
    $panels = ['super_admin', 'manager', 'teacher', 'student'];
    foreach($panels as $panelId) {
        try {
            $panel = Filament\Facades\Filament::getPanel($panelId);
            $canAccess = $user->canAccessPanel($panel);
            echo "Access to {$panelId}: " . ($canAccess ? 'ALLOWED' : 'DENIED') . PHP_EOL;
        } catch (\Exception $e) {
            echo "Access to {$panelId}: ERROR (" . $e->getMessage() . ")" . PHP_EOL;
        }
    }
    
} else {
    echo "User not found: " . $email . PHP_EOL;
}
