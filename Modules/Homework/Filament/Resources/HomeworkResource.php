<?php

namespace Modules\Homework\Filament\Resources;

use Modules\Homework\Models\Homework;
use Modules\Homework\Filament\Resources\Pages\ListHomeworks;
use Modules\Homework\Filament\Resources\Pages\CreateHomework;
use Modules\Homework\Filament\Resources\Pages\EditHomework;
use Modules\Homework\Filament\Resources\RelationManagers\SubmissionsRelationManager;
use Modules\Homework\Filament\Resources\Schemas\HomeworkForm;
use Modules\Homework\Filament\Resources\Tables\HomeworksTable;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use BackedEnum;
use UnitEnum;

class HomeworkResource extends Resource
{
    protected static ?string $model = Homework::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPencilSquare;

    protected static string|UnitEnum|null $navigationGroup = 'Pembelajaran';

    protected static ?string $navigationLabel = 'Tugas';

    protected static ?string $modelLabel = 'Tugas';

    protected static ?string $pluralModelLabel = 'Tugas';

    protected static ?int $navigationSort = 5;

    public static function canViewAny(): bool
    {
        return auth()->user()->hasRole('teacher');
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('teacher_id', auth()->id());
    }

    public static function mutateFormDataBeforeCreate(array $data): array
    {
        $data['teacher_id'] = auth()->id();
        return $data;
    }

    public static function form(Schema $schema): Schema
    {
        return HomeworkForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return HomeworksTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            SubmissionsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListHomeworks::route('/'),
            'create' => CreateHomework::route('/create'),
            'edit' => EditHomework::route('/{record}/edit'),
        ];
    }
}
