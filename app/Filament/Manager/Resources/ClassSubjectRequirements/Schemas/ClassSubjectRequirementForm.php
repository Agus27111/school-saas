<?php

namespace App\Filament\Manager\Resources\ClassSubjectRequirements\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ClassSubjectRequirementForm
{
    public static function configure(Schema $schema): Schema
    {
        $schoolId = auth()->user()->school_id;

        return $schema->schema([
            Select::make('academic_year_id')
                ->relationship('academicYear', 'name')
                ->required()
                ->searchable(),
            Select::make('class_id')
                ->label('Kelas')
                ->options(fn () => \App\Models\Classes::where('school_id', $schoolId)->pluck('name', 'id'))
                ->required()
                ->searchable(),
            Select::make('subject_id')
                ->relationship('subject', 'name')
                ->required()
                ->searchable(),
            Select::make('teacher_id')
                ->label('Guru Pengampu')
                ->options(function () use ($schoolId) {
                    return \App\Models\Teacher::where('school_id', $schoolId)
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
                })
                ->searchable()
                ->placeholder('Pilih Guru'),
            TextInput::make('weekly_jp')
                ->label('Target JP Per Pekan')
                ->numeric()
                ->required()
                ->minValue(1),
        ]);
    }
}
