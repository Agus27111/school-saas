<?php

use App\Models\User;
use Modules\TryoutOnline\Models\TryoutPackage;
use Illuminate\Support\Facades\Auth;

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$user = User::where('email', 'teacher1.s1@school.com')->first();
if ($user) {
    Auth::login($user);
    echo "User: {$user->email}" . PHP_EOL;
    echo "Has Role 'teacher': " . ($user->hasRole('teacher') ? 'Yes' : 'No') . PHP_EOL;
    echo "Can 'Create:TryoutPackage' (Permission Check): " . ($user->can('Create:TryoutPackage') ? 'Yes' : 'No') . PHP_EOL;
    
    // Check Policy directly
    try {
        echo "Policy check (TryoutPackage::class): " . (Gate::allows('create', TryoutPackage::class) ? 'Yes' : 'No') . PHP_EOL;
    } catch (\Exception $e) {
        echo "Policy check failed: " . $e->getMessage() . PHP_EOL;
    }

    echo "Resource canCreate check: " . (\Modules\TryoutOnline\Filament\Resources\TryoutPackages\TryoutPackageResource::canCreate() ? 'Yes' : 'No') . PHP_EOL;
} else {
    echo "User not found." . PHP_EOL;
}
