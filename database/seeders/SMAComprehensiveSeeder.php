<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\ClassStudent;
use App\Models\Classes;
use App\Models\ClassSubjectRequirement;
use App\Models\School;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class SMAComprehensiveSeeder extends Seeder
{
    public function run(): void
    {
        $school = School::create([
            'name' => 'SMA Nusantara 1',
            'slug' => 'sma-nusantara-1',
            'email' => 'info@smanusantara1.sch.id',
            'address' => 'Jl. Pendidikan No. 123, Jakarta',
        ]);

        $academicYear = AcademicYear::create([
            'school_id' => $school->id,
            'name' => '2026/2027',
            'start_date' => now()->startOfYear(),
            'end_date' => now()->endOfYear(),
            'is_active' => true,
        ]);

        // Create Manager
        $manager = User::create([
            'name' => 'Manager SMA Nusantara',
            'email' => 'manager@smanusantara.sch.id',
            'password' => Hash::make('password'),
            'school_id' => $school->id,
            'is_active' => true,
        ]);
        $manager->assignRole('manager');

        // Indonesian SMA Subjects dengan JP per minggu
        $subjectsData = [
            ['name' => 'Matematika', 'code' => 'MTK', 'default_jp' => 4],
            ['name' => 'Bahasa Indonesia', 'code' => 'BIN', 'default_jp' => 4],
            ['name' => 'Bahasa Inggris', 'code' => 'BIG', 'default_jp' => 3],
            ['name' => 'Fisika', 'code' => 'FIS', 'default_jp' => 4],
            ['name' => 'Kimia', 'code' => 'KIM', 'default_jp' => 4],
            ['name' => 'Biologi', 'code' => 'BIO', 'default_jp' => 4],
            ['name' => 'Ekonomi', 'code' => 'EKO', 'default_jp' => 3],
            ['name' => 'Geografi', 'code' => 'GEO', 'default_jp' => 3],
            ['name' => 'Sosiologi', 'code' => 'SOC', 'default_jp' => 2],
            ['name' => 'Sejarah', 'code' => 'SEJ', 'default_jp' => 3],
            ['name' => 'Seni Budaya', 'code' => 'SBD', 'default_jp' => 2],
            ['name' => 'Pendidikan Jasmani', 'code' => 'PJK', 'default_jp' => 2],
            ['name' => 'Prakarya', 'code' => 'PKY', 'default_jp' => 2],
            ['name' => 'Pendidikan Agama Islam', 'code' => 'PAI', 'default_jp' => 2],
            ['name' => 'PKn', 'code' => 'PKN', 'default_jp' => 2],
        ];

        $subjects = [];
        foreach ($subjectsData as $subData) {
            $subjects[] = Subject::create([
                'school_id' => $school->id,
                'name' => $subData['name'],
                'code' => $subData['code'],
                'default_jp' => $subData['default_jp'],
            ]);
        }

        // Create Teachers (roughly 15 teachers for 15 subjects)
        $teacherSubjectMap = [
            'Matematika' => ['Guru Matematika 1', 'Guru Matematika 2'],
            'Bahasa Indonesia' => ['Guru Bahasa Indonesia'],
            'Bahasa Inggris' => ['Guru Bahasa Inggris'],
            'Fisika' => ['Guru Fisika'],
            'Kimia' => ['Guru Kimia'],
            'Biologi' => ['Guru Biologi'],
            'Ekonomi' => ['Guru Ekonomi'],
            'Geografi' => ['Guru Geografi'],
            'Sosiologi' => ['Guru Sosiologi'],
            'Sejarah' => ['Guru Sejarah'],
            'Seni Budaya' => ['Guru Seni Budaya'],
            'Pendidikan Jasmani' => ['Guru Pendidikan Jasmani'],
            'Prakarya' => ['Guru Prakarya'],
            'Pendidikan Agama Islam' => ['Guru Pendidikan Agama'],
            'PKn' => ['Guru PKn'],
        ];

        $teachers = [];
        $teacherNipCounter = 1000;

        foreach ($teacherSubjectMap as $subjectName => $teacherNames) {
            foreach ($teacherNames as $teacherName) {
                $tUser = User::create([
                    'name' => $teacherName,
                    'email' => strtolower(str_replace(' ', '.', $teacherName)) . '@smanusantara.sch.id',
                    'password' => Hash::make('password'),
                    'school_id' => $school->id,
                    'is_active' => true,
                ]);
                $tUser->assignRole('teacher');

                $teacher = Teacher::create([
                    'school_id' => $school->id,
                    'user_id' => $tUser->id,
                    'nip' => '19700101' . str_pad($teacherNipCounter++, 5, '0', STR_PAD_LEFT),
                    'phone' => '0' . rand(8, 9) . rand(100000000, 999999999),
                    'background_subject_id' => null,
                    'max_jp_weekly' => 24,
                ]);

                // Attach subject to teacher
                $subject = collect($subjects)->firstWhere('name', $subjectName);
                if ($subject) {
                    $teacher->subjects()->attach($subject->id);
                    $teachers[$teacherName] = $teacher;
                }
            }
        }

        // Create Classes: Grade 10, 11, 12 dengan 2-3 kelas masing-masing
        $classesData = [
            ['grade' => '10', 'name' => 'X-A'],
            ['grade' => '10', 'name' => 'X-B'],
            ['grade' => '10', 'name' => 'X-C'],
            ['grade' => '11', 'name' => 'XI-A'],
            ['grade' => '11', 'name' => 'XI-B'],
            ['grade' => '11', 'name' => 'XI-C'],
            ['grade' => '12', 'name' => 'XII-A'],
            ['grade' => '12', 'name' => 'XII-B'],
            ['grade' => '12', 'name' => 'XII-C'],
        ];

        $classes = [];
        $teacherArray = array_values($teachers);
        $teacherIndex = 0;

        foreach ($classesData as $classData) {
            $class = Classes::create([
                'school_id' => $school->id,
                'academic_year_id' => $academicYear->id,
                'name' => $classData['name'],
                'grade' => $classData['grade'],
                'homeroom_teacher_id' => $teacherArray[$teacherIndex % count($teacherArray)]->id,
            ]);
            $classes[] = $class;
            $teacherIndex++;
        }

        // Create Students: 15 per class = 135 students
        $studentNisCounter = 10001;
        $studentIndex = 0;

        foreach ($classes as $class) {
            for ($i = 1; $i <= 15; $i++) {
                $sUser = User::create([
                    'name' => "Siswa {$studentNisCounter}",
                    'email' => "siswa{$studentNisCounter}@smanusantara.sch.id",
                    'password' => Hash::make('password'),
                    'school_id' => $school->id,
                    'is_active' => true,
                ]);
                $sUser->assignRole('student');

                $student = Student::create([
                    'school_id' => $school->id,
                    'user_id' => $sUser->id,
                    'nis' => 'NIS' . str_pad($studentNisCounter, 5, '0', STR_PAD_LEFT),
                    'gender' => $i % 2 === 0 ? 'male' : 'female',
                    'birth_date' => now()->subYears(rand(14, 18))->subMonths(rand(0, 11))->format('Y-m-d'),
                ]);

                ClassStudent::create([
                    'class_id' => $class->id,
                    'student_id' => $student->id,
                    'academic_year_id' => $academicYear->id,
                ]);

                $studentNisCounter++;
            }
        }

        // Create ClassSubjectRequirements dengan alokasi JP yang realistis
        // Setiap kelas mendapat semua mata pelajaran
        $subjectTeacherMap = [];
        foreach ($teacherSubjectMap as $subjectName => $teacherNames) {
            $subject = collect($subjects)->firstWhere('name', $subjectName);
            if ($subject) {
                $subjectTeachers = [];
                foreach ($teacherNames as $teacherName) {
                    if (isset($teachers[$teacherName])) {
                        $subjectTeachers[] = $teachers[$teacherName];
                    }
                }
                $subjectTeacherMap[$subject->id] = $subjectTeachers;
            }
        }

        foreach ($classes as $class) {
            foreach ($subjects as $subject) {
                $teachers_for_subject = $subjectTeacherMap[$subject->id] ?? [];
                if (!empty($teachers_for_subject)) {
                    $teacher = $teachers_for_subject[array_rand($teachers_for_subject)];

                    ClassSubjectRequirement::create([
                        'school_id' => $school->id,
                        'academic_year_id' => $academicYear->id,
                        'class_id' => $class->id,
                        'subject_id' => $subject->id,
                        'teacher_id' => $teacher->id,
                        'weekly_jp' => $subject->default_jp,
                    ]);
                }
            }
        }

        $this->command->info('SMA Comprehensive seeder completed successfully!');
        $this->command->info("Created: {$school->name}");
        $this->command->info('- 1 Manager');
        $this->command->info('- ' . count($teachers) . ' Teachers');
        $this->command->info('- ' . count($classes) . ' Classes');
        $this->command->info('- ' . (count($classes) * 15) . ' Students');
        $this->command->info('- ' . (count($classes) * count($subjects)) . ' ClassSubjectRequirements');
        
        $this->command->info('');
        $this->command->info('--- Login Credentials ---');
        $this->command->info('Manager: manager@smanusantara.sch.id');
        $this->command->info('Teacher Example: ' . strtolower(str_replace(' ', '.', array_keys($teacherSubjectMap)[0])) . '@smanusantara.sch.id');
        $this->command->info('Student Example: siswa10001@smanusantara.sch.id');
        $this->command->info('Password for all: password');
        $this->command->info('-------------------------');
    }
}
