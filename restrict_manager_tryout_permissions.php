<?php

use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$manager = Role::where('name', 'manager')->first();

if (!$manager) {
    die("Manager role not found.");
}

$resources = ['TryoutPackage', 'TryoutResult'];
$restrictedActions = ['Create', 'Update', 'Delete', 'Restore', 'ForceDelete'];
$allowedActions = ['ViewAny', 'View'];

foreach ($resources as $resource) {
    // Revoke restricted permissions
    foreach ($restrictedActions as $action) {
        $permissionName = "{$action}:{$resource}";
        if ($manager->hasPermissionTo($permissionName)) {
            $manager->revokePermissionTo($permissionName);
            echo "Revoked {$permissionName} from manager." . PHP_EOL;
        }
    }

    // Ensure allowed permissions
    foreach ($allowedActions as $action) {
        $permissionName = "{$action}:{$resource}";
        if (Permission::where('name', $permissionName)->exists()) {
            if (!$manager->hasPermissionTo($permissionName)) {
                $manager->givePermissionTo($permissionName);
                echo "Granted {$permissionName} to manager." . PHP_EOL;
            }
        }
    }
}

echo "Manager permission restriction complete." . PHP_EOL;
