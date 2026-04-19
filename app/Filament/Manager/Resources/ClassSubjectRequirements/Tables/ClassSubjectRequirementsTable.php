<?php

namespace App\Filament\Manager\Resources\ClassSubjectRequirements\Tables;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;

class ClassSubjectRequirementsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('academicYear.name')
                    ->label('Tahun Ajaran')
                    ->sortable(),
                TextColumn::make('classes.name')
                    ->label('Kelas')
                    ->sortable(),
                TextColumn::make('subject.name')
                    ->label('Mata Pelajaran')
                    ->sortable(),
                TextColumn::make('weekly_jp')
                    ->label('JP/Pekan')
                    ->sortable(),
                TextColumn::make('teacher.user.name')
                    ->label('Guru Pengampu')
                    ->placeholder('Belum ditentukan')
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->bulkActions([
           BulkActionGroup::make([
            DeleteBulkAction::make(),
                ]),
                  ]);
    }
}
