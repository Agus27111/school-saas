<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Pastikan semua roles tersedia sebelum assign
        $roles = ['super_admin', 'manager', 'teacher', 'student'];
        foreach ($roles as $roleName) {
            Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'web']);
        }

        // Buat Super Admin
        $admin = User::firstOrCreate(
            ['email' => 'super@admin.com'],
            [
                'name'     => 'Super Admin',
                'password' => bcrypt('password'),
            ]
        );
        $admin->assignRole('super_admin');

        // Seed sekolah demo dengan resources lengkap
        $this->call([
            SMAComprehensiveSeeder::class,
        ]);

        $this->grantPermissionsToRoles();
    }

    protected function grantPermissionsToRoles(): void
    {
        $manager = Role::where('name', 'manager')->first();
        if ($manager) {
            $resources = ['AcademicYear', 'Classes', 'Schedule', 'Student', 'Subject', 'Teacher', 'User'];
            $actions = ['ViewAny', 'View', 'Create', 'Update', 'Delete', 'Restore', 'ForceDelete'];
            foreach ($resources as $res) {
                foreach ($actions as $act) {
                    $p = \Spatie\Permission\Models\Permission::firstOrCreate(['name' => "{$act}:{$res}", 'guard_name' => 'web']);
                    if (!$manager->hasPermissionTo($p)) $manager->givePermissionTo($p);
                }
            }
        }
        
        $teacher = Role::where('name', 'teacher')->first();
        if ($teacher) {
            $teacherRes = ['Schedule', 'Student', 'Subject', 'Classes', 'TryoutPackage', 'TryoutResult', 'Tutorial'];
            foreach ($teacherRes as $res) {
                $p = \Spatie\Permission\Models\Permission::firstOrCreate(['name' => "view_any_{$res}", 'guard_name' => 'web']);
                if (!$teacher->hasPermissionTo($p)) $teacher->givePermissionTo($p);
                $p2 = \Spatie\Permission\Models\Permission::firstOrCreate(['name' => "view_{$res}", 'guard_name' => 'web']);
                if (!$teacher->hasPermissionTo($p2)) $teacher->givePermissionTo($p2);
            }

            $pages = ['TryoutExam', 'TryoutHistory', 'TryoutRanking', 'TutorialVideoView'];
            foreach ($pages as $page) {
                $p = \Spatie\Permission\Models\Permission::firstOrCreate(['name' => "page_{$page}", 'guard_name' => 'web']);
                if (!$teacher->hasPermissionTo($p)) $teacher->givePermissionTo($p);
            }
        }
    }
}
