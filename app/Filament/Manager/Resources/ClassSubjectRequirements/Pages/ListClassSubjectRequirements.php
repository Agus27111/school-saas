<?php

namespace App\Filament\Manager\Resources\ClassSubjectRequirements\Pages;

use App\Filament\Manager\Resources\ClassSubjectRequirements\ClassSubjectRequirementResource;
use App\Models\AcademicYear;
use App\Models\Classes;
use App\Models\ClassSubjectRequirement;
use App\Models\Subject;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use App\Models\Teacher;

class ListClassSubjectRequirements extends ListRecords
{
    protected static string $resource = ClassSubjectRequirementResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('batchSetTargets')
                ->label('Batch Set Targets')
                ->icon('heroicon-o-rectangle-stack')
                ->color('success')
                ->form(function () {
$subjects = Subject::where('school_id', auth()->user()->school_id)->get();
                    $teachers = Teacher::where('school_id', auth()->user()->school_id)
                        ->with(['user', 'subjects'])
                        ->get()
                        ->mapWithKeys(function ($t) {
                            $subjectNames = $t->subjects->pluck('name')->implode(', ');
                            $label = $t->user?->name ?? "Guru #{$t->id}";
                            if ($subjectNames) {
                                $label .= " - {$subjectNames}";
                            }
                            return [$t->id => $label];
                        });

                    $classes = Classes::where('school_id', auth()->user()->school_id)->pluck('name', 'id');
                    
                    $subjectSections = [];
                    foreach ($subjects as $subject) {
                        $subjectSections[] = Grid::make(2)
                            ->schema([
                                TextInput::make("subject_{$subject->id}_jp")
                                    ->label($subject->name . " (JP)")
                                    ->numeric()
                                    ->default($subject->default_jp ?? 0),
                                Select::make("subject_{$subject->id}_teacher")
                                    ->label("Guru Pengampu")
                                    ->options($teachers)
                                    ->searchable()
                                    ->placeholder("Pilih Guru"),
                            ]);
                    }

                    return [
                        Section::make('Setting Kelas & Tahun Ajaran')
                            ->schema([
                                Select::make('academic_year_id')
                                    ->label('Tahun Ajaran')
                                    ->options(fn() => AcademicYear::where('school_id', auth()->user()->school_id)->pluck('name', 'id'))
                                    ->default(fn() => AcademicYear::where('is_active', true)->where('school_id', auth()->user()->school_id)->first()?->id)
                                    ->required(),
                                Select::make('class_ids')
                                    ->label('Pilih Kelas (Bisa banyak)')
                                    ->options($classes)
                                    ->multiple()
                                    ->required(),
                            ]),
                        Section::make('Target JP & Guru Pengampu')
                            ->description('Input jumlah JP dan tentukan guru untuk setiap mata pelajaran.')
                            ->schema($subjectSections),
                    ];
                })
                ->action(function (array $data) {
                    $academicYearId = $data['academic_year_id'];
                    $classIds = $data['class_ids'];
                    
                    $subjects = Subject::where('school_id', auth()->user()->school_id)->get();
                    
                    $createdCount = 0;
                    $warnings = [];
                    $teacherLoads = [];

                    // 1. Hitung penambahan beban untuk tiap guru dari form ini
                    foreach ($subjects as $subject) {
                        $jp = (int)($data["subject_{$subject->id}_jp"] ?? 0);
                        $teacherId = $data["subject_{$subject->id}_teacher"] ?? null;

                        if ($jp > 0 && $teacherId) {
                            $teacherLoads[$teacherId] = ($teacherLoads[$teacherId] ?? 0) + ($jp * count($classIds));
                        }
                    }

                    // 2. Cek apakah melebihi batas (Peringatan)
                    foreach ($teacherLoads as $teacherId => $newLoad) {
                        $teacher = Teacher::with('user')->find($teacherId);
                        if ($teacher) {
                            // Hitung beban saat ini yang SUDAH ADA di database (untuk kelas LAIN)
                            $existingLoad = ClassSubjectRequirement::where('teacher_id', $teacherId)
                                ->where('academic_year_id', $academicYearId)
                                ->whereNotIn('class_id', $classIds) // Jangan hitung kelas yang sedang kita update
                                ->sum('weekly_jp');
                            
                            $totalLoad = $existingLoad + $newLoad;

                            if ($totalLoad > $teacher->max_jp_weekly) {
                                $warnings[] = "{$teacher->user?->name} ({$totalLoad}/{$teacher->max_jp_weekly} JP)";
                            }
                        }
                    }

                    // 3. Eksekusi penyimpanan
                    foreach ($classIds as $classId) {
                        foreach ($subjects as $subject) {
                            $jp = $data["subject_{$subject->id}_jp"] ?? 0;
                            $teacherId = $data["subject_{$subject->id}_teacher"] ?? null;
                            
                            if ($jp > 0) {
                                ClassSubjectRequirement::updateOrCreate(
                                    [
                                        'school_id' => auth()->user()->school_id,
                                        'academic_year_id' => $academicYearId,
                                        'class_id' => $classId,
                                        'subject_id' => $subject->id,
                                    ],
                                    [
                                        'weekly_jp' => $jp,
                                        'teacher_id' => $teacherId,
                                    ]
                                );
                                $createdCount++;
                            }
                        }
                    }

                    Notification::make()
                        ->title('Batch Update Complete')
                        ->body("Successfully updated {$createdCount} requirements.")
                        ->success()
                        ->send();

                    if (!empty($warnings)) {
                        Notification::make()
                            ->title('Peringatan: Beban Guru Berlebih')
                            ->body("Guru berikut melampaui batas JP mingguan mereka: " . implode(', ', $warnings))
                            ->warning()
                            ->persistent()
                            ->send();
                    }
                }),
            Actions\CreateAction::make(),
        ];
    }
}
