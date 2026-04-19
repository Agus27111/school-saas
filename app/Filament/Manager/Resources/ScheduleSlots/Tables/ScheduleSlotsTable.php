<?php

namespace App\Filament\Manager\Resources\ScheduleSlots\Tables;

use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;


class ScheduleSlotsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('academicYear.name')
                    ->label('Tahun Ajaran')
                    ->sortable(),
                TextColumn::make('day')
                    ->label('Hari')
                    ->sortable(),
                TextColumn::make('period_number')
                    ->label('JP Ke')
                    ->sortable(),
                TextColumn::make('start_time')
                    ->label('Mulai')
                    ->time('H:i'),
                TextColumn::make('end_time')
                    ->label('Selesai')
                    ->time('H:i'),
                IconColumn::make('is_break')
                    ->label('Istirahat')
                    ->boolean(),
                TextColumn::make('label')
                    ->label('Keterangan'),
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
