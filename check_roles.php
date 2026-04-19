<?php

use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "Roles and Guards:" . PHP_EOL;
foreach(Role::all() as $role) {
    echo "Role: {$role->name}, Guard: {$role->guard_name}" . PHP_EOL;
}

echo PHP_EOL . "Permissions Count:" . PHP_EOL;
echo "Total Permissions: " . Permission::count() . PHP_EOL;

foreach(Role::all() as $role) {
    echo "Permissions for {$role->name}: " . $role->permissions()->count() . PHP_EOL;
}
