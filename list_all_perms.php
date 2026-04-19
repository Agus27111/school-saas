<?php

use Spatie\Permission\Models\Permission;

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "All Available Permissions:" . PHP_EOL;
foreach (Permission::all() as $permission) {
    echo "- {$permission->name}" . PHP_EOL;
}
