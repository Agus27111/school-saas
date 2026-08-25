<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use App\Models\School;
use App\Filament\Resources\Users\Pages\CreateUser;
use Spatie\Permission\Models\Permission;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi User')
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama')
                            ->required(),
                        TextInput::make('email')
                            ->label('Email')
                            ->email()
                            ->required(),
                        TextInput::make('password')
                            ->label('Password')
                            ->password()
                            ->required(fn ($livewire) => $livewire instanceof CreateUser)
                            ->dehydrated(fn ($state) => filled($state))
                            ->revealable(),
                        Toggle::make('is_active')
                            ->label('Aktif')
                            ->default(true),
                    ]),
                Section::make('Role & Permissions')
                    ->schema([
                        Select::make('roles')
                            ->label('Role')
                            ->multiple()
                            ->relationship(
                                name: 'roles', 
                                titleAttribute: 'name',
                                modifyQueryUsing: fn ($query) => auth()->user()->hasRole('super_admin') ? $query : $query->where('name', '!=', 'super_admin')
                            )
                            ->preload()
                            ->helperText('Pilih satu atau lebih role untuk user ini'),
                        Select::make('permissions')
                            ->label('Permissions')
                            ->multiple()
                            ->relationship(
                                name: 'permissions',
                                titleAttribute: 'name'
                            )
                            ->preload()
                            ->searchable()
                            ->helperText('Permissions tambahan langsung ke user (opsional)'),
                    ]),
                Section::make('Informasi Sekolah')
                    ->schema([
                        Select::make('school_id')
                            ->label('Sekolah')
                            ->relationship('school', 'name', modifyQueryUsing: fn ($query) => auth()->user()->hasRole('super_admin') ? $query : $query->where('id', auth()->user()->school_id))
                            ->required(),
                    ]),
            ]);
    }
}
