<?php

namespace Modules\Tutorial\Filament\Resources\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class TutorialForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                Select::make('subject_id')
                    ->label('Mata Pelajaran')
                    ->options(function () {
                        $user = auth()->user();

                        if ($user->hasRole('teacher')) {
                            $teacher = $user->teacher;
                            if ($teacher) {
                                // 1. Try explicit assignments in teacher_subjects
                                $subjects = $teacher->subjects()->orderBy('name')->pluck('subjects.name', 'subjects.id');
                                
                                if ($subjects->isNotEmpty()) {
                                    return $subjects;
                                }

                                // 2. Fallback to matching by specialization name
                                if ($teacher->specialization) {
                                    $specializationSubjects = \App\Models\Subject::query()
                                        ->where('school_id', $user->school_id)
                                        ->where('name', 'like', '%' . $teacher->specialization . '%')
                                        ->pluck('name', 'id');
                                    
                                    if ($specializationSubjects->isNotEmpty()) {
                                        return $specializationSubjects;
                                    }
                                }
                            }
                            
                            // 3. Last fallback: All subjects in the teacher's school
                            return \App\Models\Subject::query()
                                ->where('school_id', $user->school_id)
                                ->orderBy('name')
                                ->pluck('name', 'id');
                        }

                        return \App\Models\Subject::query()
                            ->when(
                                $user && ! $user->hasRole('super_admin') && $user->school_id,
                                fn ($query) => $query->where('school_id', $user->school_id)
                            )
                            ->orderBy('name')
                            ->pluck('name', 'id');
                    })
                    ->default(function () {
                        $user = auth()->user();
                        if ($user->hasRole('teacher')) {
                            return $user->teacher?->subjects?->first()?->id;
                        }
                        return null;
                    })
                    ->searchable()
                    ->preload()
                    ->required(),
                \Filament\Forms\Components\Toggle::make('is_active')
                    ->label('Aktif')
                    ->default(true),
            ]);
    }
}
