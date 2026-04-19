<?php

namespace App\Filament\Resources\Schools\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Utilities\Set;
use Illuminate\Support\Str;

class SchoolForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nama Sekolah')
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', Str::slug($state)))
                    ->required(),
                TextInput::make('slug')
                    ->label('Slug')
                    ->unique()
                    ->dehydrated(fn ($state, $record) => $record?->slug === null)
                    ->required(),
                TextInput::make('address')
                    ->label('Alamat')
                    ->required(),
                TextInput::make('phone')
                    ->label('Telepon')
                    ->required(),
                TextInput::make('email')
                    ->label('Email')
                    ->email()
                    ->required(),
                FileUpload::make('logo')
                    ->label('Logo')
                    ->disk('public')
                    ->directory('schools')
                    ->required(),
            ]);
    }
}
