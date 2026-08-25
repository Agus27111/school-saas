<?php

namespace App\Filament\Manager\Resources\Teachers\Actions;

use App\Exports\TeacherTemplateExport;
use App\Imports\TeacherImport;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Radio;
use Filament\Notifications\Notification;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Maatwebsite\Excel\Excel as ExcelFacade;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ImportTeachersAction extends Action
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->name('importTeachers');

        $this->label('Import Excel');
        $this->icon('heroicon-o-arrow-up-tray');
        $this->color('primary');
        $this->modalHeading('Import Guru dari Excel');
        $this->modalSubmitActionLabel('Mulai Import');
        $this->modalWidth('xl');

        $this->modalDescription(fn (ImportTeachersAction $action): Htmlable => $action->getModalAction('downloadTemplate'));

        $this->registerModalActions([
            Action::make('downloadTemplate')
                ->label('Download Template Excel')
                ->icon('heroicon-o-arrow-down-tray')
                ->link()
                ->action(fn (): BinaryFileResponse => \Maatwebsite\Excel\Facades\Excel::download(
                    new TeacherTemplateExport(auth()->user()->school_id),
                    'template-import-guru.xlsx',
                    ExcelFacade::XLSX,
                )),
        ]);

        $this->schema([
            FileUpload::make('file')
                ->label('File Excel')
                ->helperText('Format .xlsx, .xls, atau .csv. Kolom wajib: Nama Lengkap, NIP. Kolom lainnya opsional.')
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
                ->label('Jika NIP sudah terdaftar')
                ->options([
                    'skip' => 'Lewati, data tidak diubah',
                    'update' => 'Perbarui data guru tersebut',
                ])
                ->default('skip')
                ->inline(),
        ]);

        $this->action(function (ImportTeachersAction $action, array $data): void {
            /** @var TemporaryUploadedFile $file */
            $file = $data['file'];

            if (! $file instanceof TemporaryUploadedFile) {
                return;
            }

            $tmpPath = $this->prepareTempFile($file);

            try {
                $sheets = \Maatwebsite\Excel\Facades\Excel::toArray(new TeacherImport, $tmpPath);
            } finally {
                @unlink($tmpPath);
            }

            $rows = $sheets[0] ?? [];

            $schoolId = auth()->user()->school_id;
            $subjectIdByName = Subject::query()
                ->where('school_id', $schoolId)
                ->pluck('id', 'name')
                ->all();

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
                        $subjectIdByName,
                        $data['duplicate_handling'] ?? 'skip',
                    );

                    $result === 'updated' ? $updated++ : $created++;
                } catch (\Throwable $e) {
                    $errors[] = 'Baris '.($index + 2).': '.$e->getMessage();
                }
            }

            $notification = Notification::make()
                ->title("Import selesai: {$created} guru baru, {$updated} diperbarui.");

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

    protected function importRow(array $row, int $schoolId, array $subjectIdByName, string $duplicateHandling): string
    {
        $clean = fn ($value) => is_string($value) ? trim($value) : $value;

        $name = $clean($row['nama_lengkap'] ?? null);
        $nip = (string) $clean($row['nip'] ?? '');
        $email = strtolower((string) $clean($row['email'] ?? ''));
        $password = (string) $clean($row['password'] ?? '');
        $subjectsCsv = $clean($row['mata_pelajaran'] ?? null);
        $background = $clean($row['background_pendidikan'] ?? null);
        $phone = $clean($row['nomor_telepon'] ?? null);
        $maxJp = $clean($row['maksimal_jp_mingguan'] ?? null);

        if (blank($name)) {
            throw new \Exception('Nama lengkap wajib diisi.');
        }

        if ($nip === '') {
            throw new \Exception('NIP wajib diisi.');
        }

        if ($email !== '' && ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new \Exception("Format email '{$email}' tidak valid.");
        }

        if ($maxJp !== null && $maxJp !== '' && ! is_numeric($maxJp)) {
            throw new \Exception("Maksimal JP '{$maxJp}' harus berupa angka.");
        }

        $existingTeacher = Teacher::query()->with('user')->where('nip', $nip)->first();

        if ($existingTeacher) {
            if ($existingTeacher->school_id !== $schoolId) {
                throw new \Exception("NIP '{$nip}' sudah terdaftar di sekolah lain.");
            }

            if ($duplicateHandling === 'skip') {
                throw new \Exception("NIP '{$nip}' sudah terdaftar, dilewati.");
            }

            $teacher = $existingTeacher;
            $user = $existingTeacher->user;
            $result = 'updated';
        } else {
            if ($email === '') {
                $email = $this->generateEmail($nip);
            }

            if (User::query()->where('email', $email)->exists()) {
                throw new \Exception("Email '{$email}' sudah digunakan akun lain.");
            }

            $teacher = new Teacher(['school_id' => $schoolId, 'nip' => $nip]);
            $user = new User(['school_id' => $schoolId, 'is_active' => true]);
            $result = 'created';
        }

        $subjectIds = [];
        $missingSubjects = [];

        if (filled($subjectsCsv)) {
            foreach (explode(',', $subjectsCsv) as $subjectName) {
                $subjectName = trim($subjectName);

                if ($subjectName === '') {
                    continue;
                }

                $subjectId = $subjectIdByName[$subjectName] ?? null;

                if (! $subjectId) {
                    $missingSubjects[] = $subjectName;
                    continue;
                }

                $subjectIds[$subjectId] = $subjectId;
            }

            if (! empty($missingSubjects)) {
                throw new \Exception('Mata pelajaran tidak ditemukan: '.implode(', ', array_unique($missingSubjects)).'.');
            }
        }

        $backgroundSubjectId = null;

        if (filled($background)) {
            $backgroundSubjectId = $subjectIdByName[$background] ?? null;

            if (! $backgroundSubjectId) {
                throw new \Exception("Background Pendidikan '{$background}' tidak ditemukan.");
            }
        }

        DB::transaction(function () use ($teacher, $user, $name, $email, $password, $nip, $phone, $backgroundSubjectId, $maxJp, $subjectIds): void {
            $user->name = $name;

            if ($email !== '') {
                $user->email = $email;
            }

            if ($password !== '') {
                $user->password = Hash::make($password);
            } elseif (! $user->exists) {
                $user->password = Hash::make($nip);
            }

            $user->save();

            if (! $user->hasRole('teacher')) {
                $user->assignRole('teacher');
            }

            $teacher->user_id = $user->id;
            $teacher->phone = $phone;
            $teacher->background_subject_id = $backgroundSubjectId;
            $teacher->max_jp_weekly = $maxJp === null || $maxJp === '' ? 24 : (int) $maxJp;
            $teacher->save();

            if (! empty($subjectIds)) {
                $teacher->subjects()->sync(array_values($subjectIds));
            }
        });

        return $result;
    }

    protected function generateEmail(string $nip): string
    {
        $slug = strtolower(preg_replace('/[^a-z0-9]/i', '', $nip));
        $slug = $slug === '' ? 'guru' : $slug;

        $email = "{$slug}@guru.sch.id";
        $suffix = 1;

        while (User::query()->where('email', $email)->exists()) {
            $email = "{$slug}{$suffix}@guru.sch.id";
            $suffix++;
        }

        return $email;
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

        $tmpPath = tempnam(sys_get_temp_dir(), 'teacher_import_').'.'.$extension;
        copy($file->getRealPath(), $tmpPath);

        return $tmpPath;
    }
}