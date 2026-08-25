<?php

namespace Modules\Homework\Filament\Resources\Schemas;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\FileUpload;

class HomeworkForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Tugas')
                    ->schema([
                        TextInput::make('title')
                            ->label('Judul Tugas')
                            ->required()
                            ->maxLength(255),
                        Textarea::make('description')
                            ->label('Deskripsi/Instruksi')
                            ->rows(4),
                        Select::make('class_id')
                            ->label('Kelas')
                            ->relationship('classroom', 'name')
                            ->required(),
                        DateTimePicker::make('due_date')
                            ->label('Batas Waktu Pengumpulan')
                            ->required(),
                    ]),
                Section::make('Lampiran')
                    ->schema([
                        FileUpload::make('attachment_path')
                            ->label('Upload File/Foto Soal (Opsional)')
                            ->directory('homeworks/attachments')
                            ->maxSize(10240),
                    ]),
            ]);
    }
}
