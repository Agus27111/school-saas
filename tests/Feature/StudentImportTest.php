<?php

namespace Tests\Feature;

use App\Exports\StudentTemplateExport;
use App\Filament\Manager\Resources\Students\Actions\ImportStudentsAction;
use App\Imports\StudentImport;
use App\Models\AcademicYear;
use App\Models\Classes;
use App\Models\ClassStudent;
use App\Models\School;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class StudentImportTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Role::create(['name' => 'student', 'guard_name' => 'web']);
    }

    public function test_template_can_be_imported_and_creates_students(): void
    {
        $school = School::create(['name' => 'SMAN Test', 'slug' => 'sman-test']);
        $academicYear = AcademicYear::create([
            'school_id' => $school->id,
            'name' => '2026/2027',
            'start_date' => '2026-07-01',
            'end_date' => '2027-06-30',
            'is_active' => true,
        ]);
        $class = Classes::create([
            'school_id' => $school->id,
            'academic_year_id' => $academicYear->id,
            'name' => 'X-A',
            'grade' => 'X',
        ]);

        $export = new StudentTemplateExport($school->id);
        $filePath = 'test-template.xlsx';
        Excel::store($export, $filePath, 'local');
        $path = storage_path('app/private/'.$filePath);

        $sheets = Excel::toArray(new StudentImport, $path);
        $rows = $sheets[0];

        $action = TestableImportStudentsAction::make('test');

        $created = 0;
        foreach ($rows as $row) {
            $result = $action->importRowPublic(
                $row,
                $school->id,
                $academicYear->id,
                [$class->name => $class->id],
                'skip',
            );
            if ($result === 'created') {
                $created++;
            }
        }

        $this->assertSame(2, $created);
        $this->assertDatabaseCount('users', 2);
        $this->assertDatabaseCount('students', 2);
        $this->assertDatabaseCount('class_students', 2);

        $student = Student::where('nis', 'NIS10001')->first();
        $this->assertNotNull($student);
        $this->assertSame($school->id, $student->school_id);
        $this->assertSame('male', $student->gender);
        $this->assertSame('2010-05-14', $student->birth_date->toDateString());
        $this->assertTrue($student->user->hasRole('student'));
        $this->assertTrue(Hash::check('12345678', $student->user->password));
        $this->assertSame($class->id, $student->classes()->wherePivot('academic_year_id', $academicYear->id)->first()->id);
    }

    public function test_duplicate_nis_with_skip_does_not_create_or_update(): void
    {
        $school = School::create(['name' => 'SMAN Test', 'slug' => 'sman-test']);
        $academicYear = AcademicYear::create([
            'school_id' => $school->id,
            'name' => '2026/2027',
            'start_date' => '2026-07-01',
            'end_date' => '2027-06-30',
            'is_active' => true,
        ]);

        $existingUser = User::create([
            'name' => 'Budi Lama',
            'email' => 'budi.santoso@gmail.com',
            'password' => Hash::make('oldpass'),
            'school_id' => $school->id,
            'is_active' => true,
        ]);
        $existingUser->assignRole('student');
        Student::create([
            'school_id' => $school->id,
            'user_id' => $existingUser->id,
            'nis' => 'NIS10001',
        ]);

        $action = TestableImportStudentsAction::make('test');

        $this->expectExceptionMessageMatches('/sudah terdaftar/');
        $action->importRowPublic([
            'nama_lengkap' => 'Budi Santoso',
            'nis' => 'NIS10001',
            'email' => 'budi.santoso@gmail.com',
            'password' => '12345678',
            'jenis_kelamin' => 'Laki-laki',
            'tanggal_lahir' => '2010-05-14',
            'alamat' => 'Jl. Merdeka No. 10',
            'kelas' => 'X-A',
        ], $school->id, $academicYear->id, [], 'skip');

        $this->assertDatabaseCount('users', 1);
        $this->assertSame('Budi Lama', $existingUser->fresh()->name);
    }

    public function test_row_with_only_required_fields_generates_email_and_password(): void
    {
        $school = School::create(['name' => 'SMAN Test', 'slug' => 'sman-test']);
        $academicYear = AcademicYear::create([
            'school_id' => $school->id,
            'name' => '2026/2027',
            'start_date' => '2026-07-01',
            'end_date' => '2027-06-30',
            'is_active' => true,
        ]);
        $class = Classes::create([
            'school_id' => $school->id,
            'academic_year_id' => $academicYear->id,
            'name' => 'X-A',
            'grade' => 'X',
        ]);

        $action = TestableImportStudentsAction::make('test');

        $action->importRowPublic([
            'nama_lengkap' => 'Dewi Lestari',
            'nis' => 'NIS20001',
            'kelas' => 'X-A',
        ], $school->id, $academicYear->id, ['X-A' => $class->id], 'skip');

        $student = Student::where('nis', 'NIS20001')->first();
        $this->assertNotNull($student);
        $this->assertSame('Dewi Lestari', $student->user->name);
        $this->assertSame('nis20001@siswa.sch.id', $student->user->email);
        $this->assertTrue(Hash::check('NIS20001', $student->user->password));
        $this->assertSame($class->id, $student->classes()->wherePivot('academic_year_id', $academicYear->id)->first()->id);
    }

    public function test_row_without_kelas_fails(): void
    {
        $school = School::create(['name' => 'SMAN Test', 'slug' => 'sman-test']);

        $action = TestableImportStudentsAction::make('test');

        $this->expectExceptionMessage('Kelas wajib diisi.');
        $action->importRowPublic([
            'nama_lengkap' => 'Tanpa Kelas',
            'nis' => 'NIS30001',
        ], $school->id, null, [], 'skip');
    }

    public function test_list_students_page_renders_import_action(): void
    {
        $school = School::create(['name' => 'SMAN Test', 'slug' => 'sman-test']);

        Role::create(['name' => 'manager', 'guard_name' => 'web']);
        $permission = \Spatie\Permission\Models\Permission::firstOrCreate([
            'name' => 'ViewAny:Student',
            'guard_name' => 'web',
        ]);
        Role::where('name', 'manager')->first()->givePermissionTo($permission);

        $manager = User::create([
            'name' => 'Manager',
            'email' => 'manager@test.sch.id',
            'password' => Hash::make('password'),
            'school_id' => $school->id,
            'is_active' => true,
        ]);
        $manager->assignRole('manager');

        $this->actingAs($manager);

        $response = $this->get('/manager/students');
        $response->assertOk();
        $response->assertSee('Import Excel');
    }
}

class TestableImportStudentsAction extends ImportStudentsAction
{
    public function importRowPublic(array $row, int $schoolId, ?int $activeYearId, array $classIdByName, string $duplicateHandling): string
    {
        return $this->importRow($row, $schoolId, $activeYearId, $classIdByName, $duplicateHandling);
    }
}

