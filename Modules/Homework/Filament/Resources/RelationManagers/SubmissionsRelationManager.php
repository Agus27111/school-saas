<?php

namespace Modules\Homework\Filament\Resources\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Actions\EditAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;

class SubmissionsRelationManager extends RelationManager
{
    protected static string $relationship = 'submissions';

    protected static ?string $recordTitleAttribute = 'student.name';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('grade')
                    ->label('Nilai')
                    ->numeric()
                    ->minValue(0)
                    ->maxValue(100),
                Textarea::make('note')
                    ->label('Catatan')
                    ->rows(3),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('student.name')
                    ->label('Nama Siswa')
                    ->searchable()
                    ->sortable(),
                ImageColumn::make('submission_path')
                    ->label('File Jawaban')
                    ->disk('public')
                    ->height(50),
                TextColumn::make('submitted_at')
                    ->label('Waktu Pengumpulan')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('grade')
                    ->label('Nilai')
                    ->sortable()
                    ->badge()
                    ->color(fn ($state) => $state >= 75 ? 'success' : ($state >= 60 ? 'warning' : 'danger')),
                TextColumn::make('note')
                    ->label('Catatan')
                    ->limit(30),
            ])
            ->filters([])
            ->headerActions([])
            ->recordActions([
                EditAction::make()
                    ->label('Beri Nilai'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
