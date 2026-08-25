<?php

namespace Tests\Feature;

use App\Exports\TeacherTemplateExport;
use App\Filament\Manager\Resources\Teachers\Actions\ImportTeachersAction;
use App\Imports\TeacherImport;
use App\Models\School;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class TeacherImportTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Role::create(['name' => 'teacher', 'guard_name' => 'web']);
    }

    public function test_template_can_be_imported_and_creates_teachers(): void
    {
        $school = School::create(['name' => 'SMAN Test', 'slug' => 'sman-test']);
        Subject::create(['school_id' => $school->id, 'name' => 'Matematika', 'code' => 'MTK']);
        Subject::create(['school_id' => $school->id, 'name' => 'Bahasa Indonesia', 'code' => 'BIN']);
        Subject::create(['school_id' => $school->id, 'name' => 'PPKn', 'code' => 'PKN']);

        $export = new TeacherTemplateExport($school->id);
        $filePath = 'test-template.xlsx';
        Excel::store($export, $filePath, 'local');
        $path = storage_path('app/private/'.$filePath);

        $sheets = Excel::toArray(new TeacherImport, $path);
        $rows = $sheets[0];

        $action = TestableImportTeachersAction::make('test');

        $created = 0;
        foreach ($rows as $row) {
            $result = $action->importRowPublic(
                $row,
                $school->id,
                Subject::where('school_id', $school->id)->pluck('id', 'name')->all(),
                'skip',
            );
            if ($result === 'created') {
                $created++;
            }
        }

        $this->assertSame(2, $created);
        $this->assertDatabaseCount('users', 2);
        $this->assertDatabaseCount('teachers', 2);

        $teacher = Teacher::where('nip', 'NIP197001012010011001')->first();
        $this->assertNotNull($teacher);
        $this->assertSame($school->id, $teacher->school_id);
        $this->assertSame(24, $teacher->max_jp_weekly);
        $this->assertTrue($teacher->user->hasRole('teacher'));
        $this->assertTrue(Hash::check('12345678', $teacher->user->password));
        $this->assertSame('Bahasa Indonesia', $teacher->subjects()->first()->name);
        $this->assertSame($teacher->subjects()->first()->id, $teacher->background_subject_id);

        $teacher2 = Teacher::where('nip', 'NIP198505152015032002')->first();
        $this->assertCount(2, $teacher2->subjects);
    }

    public function test_row_with_only_required_fields_generates_email_and_password(): void
    {
        $school = School::create(['name' => 'SMAN Test', 'slug' => 'sman-test']);

        $action = TestableImportTeachersAction::make('test');

        $action->importRowPublic([
            'nama_lengkap' => 'Bambang Wijaya',
            'nip' => 'NIP198203042009031003',
        ], $school->id, [], 'skip');

        $teacher = Teacher::where('nip', 'NIP198203042009031003')->first();
        $this->assertNotNull($teacher);
        $this->assertSame('Bambang Wijaya', $teacher->user->name);
        $this->assertSame('nip198203042009031003@guru.sch.id', $teacher->user->email);
        $this->assertTrue(Hash::check('NIP198203042009031003', $teacher->user->password));
        $this->assertSame(24, $teacher->max_jp_weekly);
    }

    public function test_row_without_nip_fails(): void
    {
        $school = School::create(['name' => 'SMAN Test', 'slug' => 'sman-test']);

        $action = TestableImportTeachersAction::make('test');

        $this->expectExceptionMessage('NIP wajib diisi.');
        $action->importRowPublic([
            'nama_lengkap' => 'Tanpa NIP',
        ], $school->id, [], 'skip');
    }

    public function test_unknown_subject_fails(): void
    {
        $school = School::create(['name' => 'SMAN Test', 'slug' => 'sman-test']);

        $action = TestableImportTeachersAction::make('test');

        $this->expectExceptionMessageMatches('/tidak ditemukan/');
        $action->importRowPublic([
            'nama_lengkap' => 'Guru X',
            'nip' => 'NIP198203042009031004',
            'mata_pelajaran' => 'Matematika, Astronomi',
        ], $school->id, ['Matematika' => 1], 'skip');
    }

    public function test_list_teachers_page_renders_import_action(): void
    {
        $school = School::create(['name' => 'SMAN Test', 'slug' => 'sman-test']);

        Role::create(['name' => 'manager', 'guard_name' => 'web']);
        $permission = \Spatie\Permission\Models\Permission::firstOrCreate([
            'name' => 'ViewAny:Teacher',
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

        $response = $this->get('/manager/teachers');
        $response->assertOk();
        $response->assertSee('Import Excel');
    }
}

class TestableImportTeachersAction extends ImportTeachersAction
{
    public function importRowPublic(array $row, int $schoolId, array $subjectIdByName, string $duplicateHandling): string
    {
        return $this->importRow($row, $schoolId, $subjectIdByName, $duplicateHandling);
    }
}