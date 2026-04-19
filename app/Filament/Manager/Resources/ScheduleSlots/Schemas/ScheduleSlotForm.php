<?php

namespace App\Filament\Manager\Resources\ScheduleSlots\Schemas;

use App\Models\AcademicYear;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ScheduleSlotForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->schema([
            Select::make('academic_year_id')
                ->relationship('academicYear', 'name')
                ->default(fn () => AcademicYear::where('is_active', true)->where('school_id', auth()->user()->school_id)->first()?->id)
                ->required()
                ->searchable(),
            Select::make('day')
                ->options([
                    'Senin' => 'Senin',
                    'Selasa' => 'Selasa',
                    'Rabu' => 'Rabu',
                    'Kamis' => 'Kamis',
                    'Jumat' => 'Jumat',
                    'Sabtu' => 'Sabtu',
                    'Minggu' => 'Minggu',
                ])
                ->required(),
            TextInput::make('period_number')
                ->label('JP Ke')
                ->numeric()
                ->required(),
            TimePicker::make('start_time')
                ->required(),
            TimePicker::make('end_time')
                ->required(),
            Toggle::make('is_break')
                ->label('Istirahat')
                ->default(false),
            TextInput::make('label')
                ->placeholder('Contoh: Istirahat 1'),
        ]);
    }
}
