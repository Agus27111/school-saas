<?php

namespace App\Filament\Manager\Resources\Schedules\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ViewColumn;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Grouping\Group;
use Filament\Tables\Table;
use App\Models\Teacher;

class SchedulesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultGroup('day')
            ->groups([
                Group::make('day')
                    ->label('Hari')
                    ->titlePrefixedWithLabel(false)
                    ->orderQueryUsing(fn ($query, $direction) =>
                        $query->orderByRaw("FIELD(day, 'Senin','Selasa','Rabu','Kamis','Jumat') $direction")
                    ),
            ])
            ->columns([
                ViewColumn::make('schedule_card')
                    ->label('')
                    ->view('filament.tables.columns.schedule-row'),
            ])
            ->filters([
                SelectFilter::make('academic_year_id')
                    ->label('Tahun Ajaran')
                    ->relationship('academicYear', 'name')
                    ->preload(),

                SelectFilter::make('class_id')
                    ->label('Kelas')
                    ->relationship('classes', 'name')
                    ->preload()
                    ->searchable(),

                SelectFilter::make('teacher_id')
                    ->label('Guru')
                    ->options(fn () => Teacher::query()
                        ->with('user')
                        ->get()
                        ->mapWithKeys(fn ($teacher) => [
                            $teacher->id => $teacher->user?->name ?? "Guru #{$teacher->id}",
                        ])
                        ->all())
                    ->searchable()
                    ->preload(),
            ])
            ->filtersLayout(FiltersLayout::AboveContent)
            ->recordActions([
                EditAction::make()->label('Edit')->icon('heroicon-m-pencil-square'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('start_time')
            ->striped(false)
            ->emptyStateHeading('Belum ada jadwal')
            ->emptyStateDescription('Tambahkan jadwal pelajaran untuk ditampilkan di sini.')
            ->emptyStateIcon('heroicon-o-calendar');
    }
}