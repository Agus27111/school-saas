<?php

namespace App\Filament\Manager\Resources\ClassSubjectRequirements\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ClassSubjectRequirementForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->schema([
            Select::make('academic_year_id')
                ->relationship('academicYear', 'name')
                ->required()
                ->searchable(),
            Select::make('class_id')
                ->relationship('classes', 'name')
                ->required()
                ->searchable(),
            Select::make('subject_id')
                ->relationship('subject', 'name')
                ->required()
                ->searchable(),
            Select::make('teacher_id')
                ->label('Guru Pengampu')
                ->options(function () {
                    return \App\Models\Teacher::where('school_id', auth()->user()->school_id)
                        ->with('user')
                        ->get()
                        ->mapWithKeys(fn ($t) => [$t->id => $t->user?->name ?? "Guru #{$t->id}"]);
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
