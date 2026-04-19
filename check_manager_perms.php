<?php

use Spatie\Permission\Models\Role;

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$role = Role::where('name', 'manager')->first();

if ($role) {
    echo "Permissions for manager role:" . PHP_EOL;
    foreach($role->permissions as $p) {
        echo "- {$p->name} ({$p->guard_name})" . PHP_EOL;
    }
} else {
    echo "Role 'manager' not found" . PHP_EOL;
}
