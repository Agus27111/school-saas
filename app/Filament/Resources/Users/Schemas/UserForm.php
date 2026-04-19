<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use App\Models\School;
use App\Filament\Resources\Users\Pages\CreateUser;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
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
                Select::make('roles')
                    ->label('Roles')
                    ->multiple()
                    ->relationship(
                        name: 'roles', 
                        titleAttribute: 'name',
                        modifyQueryUsing: fn ($query) => auth()->user()->hasRole('super_admin') ? $query : $query->where('name', '!=', 'super_admin')
                    )
                    ->preload(),
                Select::make('school_id')
                    ->label('Sekolah')
                  //hanya muncul nama sekolah yang sesuai manager
                    ->relationship('school', 'name', modifyQueryUsing: fn ($query) => auth()->user()->hasRole('super_admin') ? $query : $query->where('id', auth()->user()->school_id))
                    ->required(),
            ]);
    }
}
