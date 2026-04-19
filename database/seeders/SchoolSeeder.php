<?php

namespace Database\Seeders;

use App\Models\School;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class SchoolSeeder extends Seeder
{
    public function run(): void
    {
        // ----------------------------
        // 1. Buat Sekolah
        // ----------------------------
        $school = School::create([
            'name'    => 'SMA Nusantara 1',
            'slug'    => Str::slug('SMA Nusantara 1'),
            'address' => 'Jl. Merdeka No. 10, Jakarta Pusat',
            'phone'   => '021-555-0001',
            'email'   => 'info@smanusantara1.sch.id',
            'logo'    => null,
        ]);

        // ----------------------------
        // 2. Buat Manager (1 orang)
        // ----------------------------
        $manager = User::create([
            'name'       => 'Budi Santoso',
            'email'      => 'manager@smanusantara1.sch.id',
            'password'   => Hash::make('password'),
            'school_id'  => $school->id,
            'is_active'  => true,
        ]);
        $manager->assignRole('manager');

        // ----------------------------
        // 3. Buat Teacher (5 orang)
        // ----------------------------
        $teacherData = [
            ['name' => 'Andi Wijaya',    'specialization' => 'Matematika',         'nip' => '1980010001'],
            ['name' => 'Siti Rahayu',    'specialization' => 'Bahasa Indonesia',    'nip' => '1981020002'],
            ['name' => 'Rudi Hartono',   'specialization' => 'Fisika',              'nip' => '1982030003'],
            ['name' => 'Dewi Lestari',   'specialization' => 'Kimia',               'nip' => '1983040004'],
            ['name' => 'Ahmad Fauzi',    'specialization' => 'Bahasa Inggris',      'nip' => '1984050005'],
        ];

        foreach ($teacherData as $i => $data) {
            $emailSlug = Str::slug($data['name'], '.');
            $user = User::create([
                'name'      => $data['name'],
                'email'     => "teacher{$i}@smanusantara1.sch.id",
                'password'  => Hash::make('password'),
                'school_id' => $school->id,
                'is_active' => true,
            ]);
            $user->assignRole('teacher');

            Teacher::create([
                'school_id'      => $school->id,
                'user_id'        => $user->id,
                'nip'            => $data['nip'],
                'phone'          => '08' . str_pad($i + 1, 10, '0', STR_PAD_RIGHT),
                'specialization' => $data['specialization'],
            ]);
        }

        // ----------------------------
        // 4. Buat Student (30 orang)
        // ----------------------------
        $firstNames = [
            'Agus', 'Bima', 'Citra', 'Dian', 'Eka',
            'Fajar', 'Gita', 'Hendra', 'Indah', 'Joko',
            'Krisna', 'Laras', 'Maya', 'Nanda', 'Oscar',
            'Putri', 'Qori', 'Rizki', 'Sari', 'Teguh',
            'Umar', 'Vina', 'Wahyu', 'Xander', 'Yani',
            'Zahra', 'Arif', 'Bella', 'Chandra', 'Dika',
        ];

        $genders = ['male', 'female'];

        foreach ($firstNames as $i => $firstName) {
            $gender = ($i % 2 === 0) ? 'male' : 'female';
            $lastName = 'Pratama';
            $fullName = $firstName . ' ' . $lastName;
            $year = rand(2006, 2008);
            $month = str_pad(rand(1, 12), 2, '0', STR_PAD_LEFT);
            $day = str_pad(rand(1, 28), 2, '0', STR_PAD_LEFT);
            $nis = 'NIS' . str_pad($i + 1, 5, '0', STR_PAD_LEFT);

            $user = User::create([
                'name'      => $fullName,
                'email'     => 'student' . ($i + 1) . '@smanusantara1.sch.id',
                'password'  => Hash::make('password'),
                'school_id' => $school->id,
                'is_active' => true,
            ]);
            $user->assignRole('student');

            Student::create([
                'school_id'  => $school->id,
                'user_id'    => $user->id,
                'nis'        => $nis,
                'birth_date' => "$year-$month-$day",
                'gender'     => $gender,
                'address'    => 'Jl. Kemanggisan Raya No. ' . ($i + 1) . ', Jakarta Barat',
            ]);
        }

        $this->command->info("✅ School '{$school->name}' berhasil dibuat!");
        $this->command->info("   → 1 Manager  : manager@smanusantara1.sch.id");
        $this->command->info("   → 5 Teacher  : teacher0–4@smanusantara1.sch.id");
        $this->command->info("   → 30 Student : student1–30@smanusantara1.sch.id");
        $this->command->info("   Semua password: password");
    }
}
