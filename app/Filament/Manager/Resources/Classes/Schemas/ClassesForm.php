<?php

namespace App\Filament\Manager\Resources\Classes\Schemas;

use App\Models\AcademicYear;
use App\Models\Classes;
use App\Models\Student;
use App\Models\Teacher;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ClassesForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Kelas')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                Select::make('academic_year_id')
                                    ->label('Tahun Ajaran')
                                    ->options(fn () => AcademicYear::query()
                                        ->orderByDesc('is_active')
                                        ->orderByDesc('start_date')
                                        ->pluck('name', 'id'))
                                    ->searchable()
                                    ->preload()
                                    ->required(),
                                TextInput::make('name')
                                    ->label('Nama Kelas')
                                    ->required()
                                    ->maxLength(255),
                                TextInput::make('grade')
                                    ->label('Tingkat')
                                    ->maxLength(100),
                                Select::make('homeroom_teacher_id')
                                    ->label('Wali Kelas')
                                    ->options(fn () => Teacher::query()
                                        ->with('user')
                                        ->get()
                                        ->mapWithKeys(fn (Teacher $teacher) => [
                                            $teacher->id => $teacher->user?->name
                                                ? $teacher->user->name . ($teacher->nip ? " ({$teacher->nip})" : '')
                                                : 'Guru #' . $teacher->id,
                                        ])
                                        ->all())
                                    ->searchable()
                                    ->preload(),
                            ]),
                    ]),
                Section::make('Anggota Kelas')
                    ->schema([
                        Select::make('student_ids')
                            ->label('Siswa')
                            ->options(fn () => Student::query()
                                ->with('user')
                                ->get()
                                ->mapWithKeys(fn (Student $student) => [
                                    $student->id => $student->user?->name
                                        ? $student->user->name . ($student->nis ? " ({$student->nis})" : '')
                                        : 'Siswa #' . $student->id,
                                ])
                                ->all())
                            ->multiple()
                            ->searchable()
                            ->preload()
                            ->dehydrated(false)
                            ->helperText('Pemilihan ini akan menyimpan siswa ke kelas pada tahun ajaran kelas tersebut.')
                            ->afterStateHydrated(function (Select $component, ?Classes $record): void {
                                if (! $record) {
                                    $component->state([]);

                                    return;
                                }

                                $component->state(
                                    $record->students()
                                        ->wherePivot('academic_year_id', $record->academic_year_id)
                                        ->pluck('students.id')
                                        ->all()
                                );
                            })
                            ->saveRelationshipsUsing(function (?Classes $record, ?array $state): void {
                                if (! $record) {
                                    return;
                                }

                                $academicYearId = $record->academic_year_id;

                                $syncData = collect($state ?? [])
                                    ->mapWithKeys(fn ($studentId) => [
                                        $studentId => ['academic_year_id' => $academicYearId],
                                    ])
                                    ->all();

                                $record->students()->sync($syncData);
                            }),
                    ]),
            ]);
    }
}
