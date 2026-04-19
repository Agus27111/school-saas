<?php

namespace App\Filament\Manager\Resources\Subjects\Schemas;

use App\Models\Subject;
use App\Models\Teacher;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Toggle;

class SubjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Mata Pelajaran')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('name')
                                    ->label('Nama Mata Pelajaran')
                                    ->required()
                                    ->maxLength(255),
                                TextInput::make('code')
                                    ->label('Kode Mapel')
                                    ->maxLength(50),
                                TextInput::make('default_jp')
                                    ->label('JP Default')
                                    ->numeric()
                                    ->default(0),
                            ]),
                    ]),
                Section::make('Guru Pengampu')
                    ->schema([
                        Select::make('teacher_ids')
                            ->label('Guru')
                            //hanya guru dalam sekolah yang sama dengan manager
                            ->options(fn () => Teacher::query()
                                ->with('user')
                                ->where('school_id', auth()->user()->school_id)
                                ->get()
                                ->mapWithKeys(fn (Teacher $teacher) => [
                                    $teacher->id => $teacher->user?->name
                                        ? $teacher->user->name . ($teacher->nip ? " ({$teacher->nip})" : '')
                                        : 'Guru #' . $teacher->id,
                                ])
                                ->all())
                            ->multiple()
                            ->searchable()
                            ->preload()
                            ->dehydrated(false)
                            ->afterStateHydrated(function (Select $component, ?Subject $record): void {
                                if (! $record) {
                                    $component->state([]);

                                    return;
                                }

                                $component->state($record->teachers()->pluck('teachers.id')->all());
                            })
                            ->saveRelationshipsUsing(function (?Subject $record, ?array $state): void {
                                if (! $record) {
                                    return;
                                }

                                $record->teachers()->sync($state ?? []);
                            }),
                    ]),
            ]);
    }
}
