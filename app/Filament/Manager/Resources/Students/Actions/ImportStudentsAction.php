<?php

namespace App\Filament\Manager\Resources\Students\Actions;

use App\Exports\StudentTemplateExport;
use App\Imports\StudentImport;
use App\Models\AcademicYear;
use App\Models\ClassStudent;
use App\Models\Classes;
use App\Models\Student;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Radio;
use Filament\Notifications\Notification;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Maatwebsite\Excel\Excel as ExcelFacade;
use PhpOffice\PhpSpreadsheet\Shared\Date as SpreadsheetDate;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ImportStudentsAction extends Action
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->name('importStudents');

        $this->label('Import Excel');
        $this->icon('heroicon-o-arrow-up-tray');
        $this->color('primary');
        $this->modalHeading('Import Siswa dari Excel');
        $this->modalSubmitActionLabel('Mulai Import');
        $this->modalWidth('xl');

        $this->modalDescription(fn (ImportStudentsAction $action): Htmlable => $action->getModalAction('downloadTemplate'));

        $this->registerModalActions([
            Action::make('downloadTemplate')
                ->label('Download Template Excel')
                ->icon('heroicon-o-arrow-down-tray')
                ->link()
                ->action(fn (): BinaryFileResponse => \Maatwebsite\Excel\Facades\Excel::download(
                    new StudentTemplateExport(auth()->user()->school_id),
                    'template-import-siswa.xlsx',
                    ExcelFacade::XLSX,
                )),
        ]);

        $this->schema([
            FileUpload::make('file')
                ->label('File Excel')
                ->helperText('Format .xlsx, .xls, atau .csv. Kolom wajib: Nama Lengkap, NIS, Kelas. Kolom lainnya opsional.')
                ->acceptedFileTypes([
                    'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                    'application/vnd.ms-excel',
                    'application/zip',
                    'application/octet-stream',
                    'text/csv',
                    'text/plain',
                ])
                ->rules(['extensions:xlsx,xls,csv'])
                ->maxSize(5120)
                ->storeFiles(false)
                ->required(),
            Radio::make('duplicate_handling')
                ->label('Jika NIS sudah terdaftar')
                ->options([
                    'skip' => 'Lewati, data tidak diubah',
                    'update' => 'Perbarui data siswa tersebut',
                ])
                ->default('skip')
                ->inline(),
        ]);

        $this->action(function (ImportStudentsAction $action, array $data): void {
            /** @var TemporaryUploadedFile $file */
            $file = $data['file'];

            if (! $file instanceof TemporaryUploadedFile) {
                return;
            }

            $tmpPath = $this->prepareTempFile($file);

            try {
                $sheets = \Maatwebsite\Excel\Facades\Excel::toArray(new StudentImport, $tmpPath);
            } finally {
                @unlink($tmpPath);
            }

            $rows = $sheets[0] ?? [];

            $schoolId = auth()->user()->school_id;
            $activeYearId = AcademicYear::query()
                ->where('school_id', $schoolId)
                ->where('is_active', true)
                ->value('id');

            $classIdByName = [];
            $classes = Classes::query()->where('school_id', $schoolId)->get();

            foreach ($classes as $class) {
                if ($class->academic_year_id === $activeYearId) {
                    $classIdByName[$class->name] = $class->id;
                }
            }

            foreach ($classes as $class) {
                $classIdByName[$class->name] ??= $class->id;
            }

            $created = 0;
            $updated = 0;
            $errors = [];

            foreach ($rows as $index => $row) {
                if (empty($row) || $this->isRowEmpty($row)) {
                    continue;
                }

                try {
                    $result = $this->importRow(
                        $row,
                        $schoolId,
                        $activeYearId,
                        $classIdByName,
                        $data['duplicate_handling'] ?? 'skip',
                    );

                    $result === 'updated' ? $updated++ : $created++;
                } catch (\Throwable $e) {
                    $errors[] = 'Baris '.($index + 2).': '.$e->getMessage();
                }
            }

            $notification = Notification::make()
                ->title("Import selesai: {$created} siswa baru, {$updated} diperbarui.");

            if (! empty($errors)) {
                $visibleErrors = array_slice($errors, 0, 20);
                $body = "Total baris: ".($created + $updated + count($errors)).'. Baris gagal: '.count($errors).'.';

                if (! empty($visibleErrors)) {
                    $body .= "\n\n".implode("\n", $visibleErrors);

                    if (count($errors) > count($visibleErrors)) {
                        $body .= "\n... dan ".count($errors).' lainnya';
                    }
                }

                $notification->danger()->body($body);
            } else {
                $notification->success();
            }

            $notification->send();

            if (count($errors) === ($created + $updated + count($errors))) {
                $action->failure();
            }
        });
    }

    protected function importRow(array $row, int $schoolId, ?int $activeYearId, array $classIdByName, string $duplicateHandling): string
    {
        $clean = fn ($value) => is_string($value) ? trim($value) : $value;

        $name = $clean($row['nama_lengkap'] ?? null);
        $nis = (string) $clean($row['nis'] ?? '');
        $email = strtolower((string) $clean($row['email'] ?? ''));
        $password = (string) $clean($row['password'] ?? '');
        $gender = $clean($row['jenis_kelamin'] ?? null);
        $birthDate = $clean($row['tanggal_lahir'] ?? null);
        $address = $clean($row['alamat'] ?? null);
        $className = $clean($row['kelas'] ?? null);

        if (blank($name)) {
            throw new \Exception('Nama lengkap wajib diisi.');
        }

        if ($nis === '') {
            throw new \Exception('NIS wajib diisi.');
        }

        if (blank($className)) {
            throw new \Exception('Kelas wajib diisi.');
        }

        if ($email !== '' && ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new \Exception("Format email '{$email}' tidak valid.");
        }

        $existingStudent = Student::query()->with('user')->where('nis', $nis)->first();

        if ($existingStudent) {
            if ($existingStudent->school_id !== $schoolId) {
                throw new \Exception("NIS '{$nis}' sudah terdaftar di sekolah lain.");
            }

            if ($duplicateHandling === 'skip') {
                throw new \Exception("NIS '{$nis}' sudah terdaftar, dilewati.");
            }

            $student = $existingStudent;
            $user = $existingStudent->user;
            $result = 'updated';
        } else {
            if ($email === '') {
                $email = $this->generateEmail($nis);
            }

            if (User::query()->where('email', $email)->exists()) {
                throw new \Exception("Email '{$email}' sudah digunakan akun lain.");
            }

            $student = new Student(['school_id' => $schoolId, 'nis' => $nis]);
            $user = new User(['school_id' => $schoolId, 'is_active' => true]);
            $result = 'created';
        }

        DB::transaction(function () use ($student, $user, $name, $email, $password, $nis, $gender, $birthDate, $address, $className, $activeYearId, $classIdByName): void {
            $user->name = $name;

            if ($email !== '') {
                $user->email = $email;
            }

            if ($password !== '') {
                $user->password = Hash::make($password);
            } elseif (! $user->exists) {
                $user->password = Hash::make($nis);
            }

            $user->save();

            if (! $user->hasRole('student')) {
                $user->assignRole('student');
            }

            $student->user_id = $user->id;
            $student->gender = $this->normalizeGender($gender);
            $student->birth_date = $this->normalizeBirthDate($birthDate);
            $student->address = $address;
            $student->save();

            if ($activeYearId) {
                ClassStudent::query()
                    ->where('student_id', $student->id)
                    ->where('academic_year_id', $activeYearId)
                    ->delete();
            }

            if (filled($className)) {
                $classId = $classIdByName[$className] ?? null;

                if (! $classId) {
                    throw new \Exception("Kelas '{$className}' tidak ditemukan di sekolah ini.");
                }

                if ($activeYearId) {
                    ClassStudent::create([
                        'class_id' => $classId,
                        'student_id' => $student->id,
                        'academic_year_id' => $activeYearId,
                    ]);
                }
            }
        });

        return $result;
    }

    protected function generateEmail(string $nis): string
    {
        $slug = strtolower(preg_replace('/[^a-z0-9]/i', '', $nis));
        $slug = $slug === '' ? 'siswa' : $slug;

        $email = "{$slug}@siswa.sch.id";
        $suffix = 1;

        while (User::query()->where('email', $email)->exists()) {
            $email = "{$slug}{$suffix}@siswa.sch.id";
            $suffix++;
        }

        return $email;
    }

    protected function normalizeGender(?string $value): ?string
    {
        if (blank($value)) {
            return null;
        }

        $normalized = strtolower(trim((string) $value));

        if (in_array($normalized, ['male', 'laki-laki', 'laki laki', 'l', 'pria', 'lk'], true)) {
            return 'male';
        }

        if (in_array($normalized, ['female', 'perempuan', 'p', 'wanita', 'pr'], true)) {
            return 'female';
        }

        throw new \Exception("Jenis kelamin '{$value}' tidak valid (gunakan Laki-laki/Perempuan).");
    }

    protected function normalizeBirthDate(mixed $value): ?string
    {
        if (blank($value)) {
            return null;
        }

        if ($value instanceof \DateTimeInterface) {
            return $value->format('Y-m-d');
        }

        if (is_numeric($value)) {
            return SpreadsheetDate::excelToDateTimeObject((float) $value)->format('Y-m-d');
        }

        $value = trim((string) $value);

        if (preg_match('#^\d{1,2}/\d{1,2}/\d{4}$#', $value)) {
            [$day, $month, $year] = explode('/', $value);

            return sprintf('%04d-%02d-%02d', $year, $month, $day);
        }

        try {
            return Carbon::parse($value)->format('Y-m-d');
        } catch (\Throwable) {
            throw new \Exception("Tanggal lahir '{$value}' tidak valid (gunakan format YYYY-MM-DD).");
        }
    }

    protected function isRowEmpty(array $row): bool
    {
        return empty(array_filter($row, fn ($value) => filled($value)));
    }

    protected function prepareTempFile(TemporaryUploadedFile $file): string
    {
        $extension = strtolower(pathinfo($file->getClientOriginalName(), PATHINFO_EXTENSION));

        if (! in_array($extension, ['xlsx', 'xls', 'csv'], true)) {
            $extension = 'xlsx';
        }

        $tmpPath = tempnam(sys_get_temp_dir(), 'student_import_').'.'.$extension;
        copy($file->getRealPath(), $tmpPath);

        return $tmpPath;
    }
}