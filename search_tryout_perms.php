<?php

use Spatie\Permission\Models\Permission;

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$perms = Permission::where('name', 'like', '%Tryout%')->get();
if ($perms->count() > 0) {
    echo "Found " . $perms->count() . " Tryout permissions:" . PHP_EOL;
    foreach ($perms as $p) {
        echo "- {$p->name}" . PHP_EOL;
    }
} else {
    echo "No Tryout permissions found." . PHP_EOL;
}
