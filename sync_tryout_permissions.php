<?php

use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$teacher = Role::where('name', 'teacher')->first();
$manager = Role::where('name', 'manager')->first();
$superAdmin = Role::where('name', 'super_admin')->first();

if (!$teacher || !$manager || !$superAdmin) {
    die("Roles not found. Make sure roles are seeded.");
}

$resources = ['TryoutPackage', 'TryoutResult'];
$actions = ['ViewAny', 'View', 'Create', 'Update', 'Delete', 'Restore', 'ForceDelete'];

foreach ($resources as $resource) {
    foreach ($actions as $action) {
        $permissionName = "{$action}:{$resource}";
        $permission = Permission::firstOrCreate([
            'name' => $permissionName,
            'guard_name' => 'web'
        ]);
        
        echo "Ensured permission: {$permissionName}" . PHP_EOL;

        // Assign to Super Admin (always)
        if (!$superAdmin->hasPermissionTo($permissionName)) {
            $superAdmin->givePermissionTo($permissionName);
        }

        // Assign to Manager (always)
        if (!$manager->hasPermissionTo($permissionName)) {
            $manager->givePermissionTo($permissionName);
        }

        // Assign to Teacher (always)
        if (!$teacher->hasPermissionTo($permissionName)) {
            $teacher->givePermissionTo($permissionName);
        }
    }
}

// Special case: Ensure teachers have view access to Students and Classes (core resources)
$coreResources = ['Student', 'Classes', 'Subject'];
$coreActions = ['ViewAny', 'View'];

foreach ($coreResources as $resource) {
    foreach ($coreActions as $action) {
        $permissionName = "{$action}:{$resource}";
        if (Permission::where('name', $permissionName)->exists()) {
            if (!$teacher->hasPermissionTo($permissionName)) {
                $teacher->givePermissionTo($permissionName);
                echo "Granted {$permissionName} to teacher." . PHP_EOL;
            }
        }
    }
}

echo "Permission sync complete." . PHP_EOL;
