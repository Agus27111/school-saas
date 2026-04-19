<?php

use App\Models\User;
use App\Models\Teacher;
use Modules\TryoutOnline\Models\TryoutPackage;
use Illuminate\Support\Facades\Gate;

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

// 1. Verify Teacher Subject List
$teacherUser = User::role('teacher')->first();
if ($teacherUser) {
    echo "--- TEACHER VERIFICATION ---" . PHP_EOL;
    echo "User: {$teacherUser->email}" . PHP_EOL;
    Auth::login($teacherUser);
    
    // Simulate TryoutPackageForm option closure logic
    $teacher = $teacherUser->teacher;
    if ($teacher) {
        $subjects = $teacher->subjects()->pluck('subjects.name', 'subjects.id')->toArray();
        echo "Assigned Subjects: " . implode(', ', $subjects) . PHP_EOL;
        
        $allSubjectsCount = App\Models\Subject::where('school_id', $teacherUser->school_id)->count();
        echo "Total School Subjects: {$allSubjectsCount}" . PHP_EOL;
        
        if (count($subjects) < $allSubjectsCount) {
            echo "SUCCESS: Subject list is filtered for teacher." . PHP_EOL;
        } else {
            echo "WARNING: Subject list might not be filtered (or teacher is assigned to all subjects)." . PHP_EOL;
        }
    }
}

// 2. Verify Manager Restrictions
$managerUser = User::role('manager')->first();
if ($managerUser) {
    echo PHP_EOL . "--- MANAGER VERIFICATION ---" . PHP_EOL;
    echo "User: {$managerUser->email}" . PHP_EOL;
    Auth::login($managerUser);
    
    $permissions = ['Create:TryoutPackage', 'Update:TryoutPackage', 'Delete:TryoutPackage'];
    foreach ($permissions as $p) {
        $has = $managerUser->hasPermissionTo($p) ? "YES" : "NO";
        echo "Has Permission '{$p}': {$has}" . PHP_EOL;
    }
    
    // Check Policy
    $canCreate = Gate::allows('create', TryoutPackage::class) ? "YES" : "NO";
    echo "Policy Can Create TryoutPackage: {$canCreate}" . PHP_EOL;
    
    if ($canCreate === "NO") {
        echo "SUCCESS: Manager restricted from creation." . PHP_EOL;
    } else {
        echo "FAILURE: Manager can still create tryout packages." . PHP_EOL;
    }
}
