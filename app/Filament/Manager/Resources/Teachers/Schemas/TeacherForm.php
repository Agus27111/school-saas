<?php

namespace App\Filament\Manager\Resources\Teachers\Schemas;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Illuminate\Support\Facades\Hash;
use Filament\Forms\Components\Select;
use App\Models\Subject;


class TeacherForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Akun User')
                    ->description('Informasi login untuk guru')
                    ->schema([
                        TextInput::make('user.name')
                            ->label('Nama Lengkap')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('user.email')
                            ->label('Email')
                            ->email()
                            ->required()
                            ->unique('users', 'email', ignorable: function ($record) {
                                return $record?->user;
                            }),
                        TextInput::make('user.password')
                            ->label('Password')
                            ->password()
                            ->dehydrated(fn ($state) => filled($state))
                            ->required(fn (string $operation): bool => $operation === 'create'),
                    ])->columns(2),

                Section::make('Detail Guru')
                    ->description('Informasi profesi guru')
                    ->schema([
                        TextInput::make('nip')
                            ->label('NIP')
                            ->required()
                            ->unique('teachers', 'nip', ignoreRecord: true),
                        Select::make('background_subject_id')
                            ->label('Background Pendidikan')
                            ->relationship('backgroundSubject', 'name', modifyQueryUsing: fn ($query) => $query->where('school_id', auth()->user()->school_id))
                            ->preload()
                            ->searchable()
                            ->helperText('Latar belakang pendidikan guru (bisa berbeda dengan mapel yang diajar)'),
                        Select::make('subjects')
                            ->label('Mata Pelajaran / Spesialisasi')
                            ->multiple()
                            ->options(fn () => \App\Models\Subject::where('school_id', auth()->user()->school_id)->pluck('name', 'id'))
                            ->preload()
                            ->searchable()
                            ->createOptionForm([
                                TextInput::make('name')
                                    ->label('Nama Mata Pelajaran')
                                    ->required()
                                    ->maxLength(255),
                                TextInput::make('code')
                                    ->label('Kode Mapel')
                                    ->maxLength(50),
                            ])
                            ->createOptionUsing(fn (array $data) => \App\Models\Subject::create([
                                'name' => $data['name'],
                                'code' => $data['code'] ?? null,
                                'school_id' => auth()->user()->school_id,
                            ])->id),
                        TextInput::make('phone')
                            ->label('Nomor Telepon')
                            ->tel()
                            ->maxLength(20),
                        TextInput::make('max_jp_weekly')
                            ->label('Maksimal JP Mingguan')
                            ->numeric()
                            ->default(24)
                            ->suffix('JP')
                            ->helperText('Batas maksimal jam mengajar guru per minggu.'),
                    ])->columns(2),
            ]);
    }
}
