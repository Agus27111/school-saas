<?php

namespace App\Filament\Manager\Resources\AcademicYears\Schemas;

use Filament\Schemas\Schema;

class AcademicYearForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                \Filament\Schemas\Components\Section::make('Informasi Tahun Ajaran')
                    ->schema([
                        \Filament\Forms\Components\TextInput::make('name')
                            ->label('Tahun Ajaran')
                            ->placeholder('Contoh: 2023/2024')
                            ->required()
                            ->maxLength(255),
                        \Filament\Forms\Components\DatePicker::make('start_date')
                            ->label('Tanggal Mulai')
                            ->required(),
                        \Filament\Forms\Components\DatePicker::make('end_date')
                            ->label('Tanggal Selesai')
                            ->required(),
                        \Filament\Forms\Components\Toggle::make('is_active')
                            ->label('Status Aktif')
                            ->default(true),
                    ])
                    ->columns(2),
            ]);
    }
}
