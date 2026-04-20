<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

echo "Searching for 'management-schools' in database:\n";
$tables = DB::select('SHOW TABLES');
foreach ($tables as $table) {
    $tableName = array_values((array)$table)[0];
    try {
        $columns = DB::getSchemaBuilder()->getColumnListing($tableName);
        foreach ($columns as $column) {
            $results = DB::table($tableName)->where($column, 'like', '%management-schools%')->get();
            if ($results->count() > 0) {
                echo "Found in Table: $tableName | Column: $column\n";
                foreach ($results as $row) {
                    print_r($row);
                }
            }
        }
    } catch (\Exception $e) {
        // Skip tables that don't allow listing or have issues
    }
}

echo "\nChecking current config('app.name'): " . config('app.name') . "\n";
echo "Checking env('APP_NAME'): " . env('APP_NAME') . "\n";
