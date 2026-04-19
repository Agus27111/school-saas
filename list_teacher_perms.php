<?php

use Spatie\Permission\Models\Role;

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$teacher = Role::where('name', 'teacher')->first();
if ($teacher) {
    echo "Permissions for teacher:" . PHP_EOL;
    foreach ($teacher->permissions as $permission) {
        echo "- {$permission->name}" . PHP_EOL;
    }
} else {
    echo "Teacher role not found." . PHP_EOL;
}
