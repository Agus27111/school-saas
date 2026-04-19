<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\Classes;
use App\Models\School;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class SchoolResourceSeeder extends Seeder
{
    public function run(): void
    {
        $schoolData = [
            [
                'name' => 'SMA Nusantara 1',
                'email' => 'info@smanusantara1.sch.id',
                'manager_email' => 'manager1@school.com',
            ],
            [
                'name' => 'SMK Bina Karya',
                'email' => 'info@smkbinakarya.sch.id',
                'manager_email' => 'manager2@school.com',
            ],
        ];

        foreach ($schoolData as $index => $sData) {
            // 1. Create School
            $school = School::create([
                'name' => $sData['name'],
                'slug' => Str::slug($sData['name']),
                'email' => $sData['email'],
                'address' => 'Alamat Sekolah ' . ($index + 1),
            ]);

            // 2. Create Academic Year
            $academicYear = AcademicYear::create([
                'school_id' => $school->id,
                'name' => '2023/2024',
                'start_date' => now()->startOfYear(),
                'end_date' => now()->endOfYear(),
                'is_active' => true,
            ]);

            // 3. Create Manager
            $manager = User::create([
                'name' => 'Manager ' . $school->name,
                'email' => $sData['manager_email'],
                'password' => Hash::make('password'),
                'school_id' => $school->id,
                'is_active' => true,
            ]);
            $manager->assignRole('manager');

            // 4. Create Subjects
            $subjects = ['Matematika', 'Bahasa Indonesia', 'Bahasa Inggris', 'IPA', 'IPS'];
            $subjectModels = [];
            foreach ($subjects as $subName) {
                $subjectModels[] = Subject::create([
                    'school_id' => $school->id,
                    'name' => $subName,
                    'code' => strtoupper(substr($subName, 0, 3)) . '-' . $school->id,
                ]);
            }

            // 5. Create 5 Teachers
            $teachers = [];
            for ($i = 1; $i <= 5; $i++) {
                $tUser = User::create([
                    'name' => "Guru {$i} - {$school->name}",
                    'email' => "teacher{$i}.s" . ($index + 1) . "@school.com",
                    'password' => Hash::make('password'),
                    'school_id' => $school->id,
                    'is_active' => true,
                ]);
                $tUser->assignRole('teacher');

                $teachers[] = Teacher::create([
                    'school_id' => $school->id,
                    'user_id' => $tUser->id,
                    'nip' => 'NIP' . ($index + 1) . $i . rand(100, 999),
                    'specialization' => $subjects[array_rand($subjects)],
                ]);
            }

            // 6. Create 2 Classes
            $classes = [];
            for ($i = 1; $i <= 2; $i++) {
                $classes[] = Classes::create([
                    'school_id' => $school->id,
                    'academic_year_id' => $academicYear->id,
                    'name' => "Kelas " . ($i === 1 ? 'X-A' : 'XI-B'),
                    'grade' => $i === 1 ? '10' : '11',
                    'homeroom_teacher_id' => $teachers[$i - 1]->id,
                ]);
            }

            // 7. Create 30 Students
            for ($i = 1; $i <= 30; $i++) {
                $sUser = User::create([
                    'name' => "Siswa {$i} - {$school->name}",
                    'email' => "student{$i}.s" . ($index + 1) . "@school.com",
                    'password' => Hash::make('password'),
                    'school_id' => $school->id,
                    'is_active' => true,
                ]);
                $sUser->assignRole('student');

                $student = Student::create([
                    'school_id' => $school->id,
                    'user_id' => $sUser->id,
                    'nis' => 'NIS' . ($index + 1) . str_pad($i, 3, '0', STR_PAD_LEFT),
                    'gender' => $i % 2 === 0 ? 'male' : 'female',
                    'birth_date' => now()->subYears(rand(15, 18))->format('Y-m-d'),
                ]);

                // Distribute students into the 2 classes
                $targetClass = $classes[$i % 2];
                $targetClass->students()->attach($student->id, ['academic_year_id' => $academicYear->id]);
            }

            $this->command->info("Seeded school: {$school->name}");
        }
    }
}
