<?php

use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$roles = ['manager', 'teacher', 'student'];
$dashboardPermission = 'page_Dashboard';

// Ensure permission exists
$permission = Permission::firstOrCreate([
    'name' => $dashboardPermission,
    'guard_name' => 'web'
]);

echo "Permission '{$dashboardPermission}' ensured." . PHP_EOL;

foreach ($roles as $roleName) {
    $role = Role::where('name', $roleName)->first();
    if ($role) {
        if (!$role->hasPermissionTo($dashboardPermission)) {
            $role->givePermissionTo($dashboardPermission);
            echo "Granted '{$dashboardPermission}' to '{$roleName}'." . PHP_EOL;
        } else {
            echo "'{$roleName}' already has '{$dashboardPermission}'." . PHP_EOL;
        }
    } else {
        echo "Role '{$roleName}' not found." . PHP_EOL;
    }
}

echo "Permission fix complete." . PHP_EOL;
