<?php

namespace App\Filament\Manager\Resources\ClassSubjectRequirements;

use App\Filament\Manager\Resources\ClassSubjectRequirements\Pages\CreateClassSubjectRequirement;
use App\Filament\Manager\Resources\ClassSubjectRequirements\Pages\EditClassSubjectRequirement;
use App\Filament\Manager\Resources\ClassSubjectRequirements\Pages\ListClassSubjectRequirements;
use App\Filament\Manager\Resources\ClassSubjectRequirements\Schemas\ClassSubjectRequirementForm;
use App\Filament\Manager\Resources\ClassSubjectRequirements\Tables\ClassSubjectRequirementsTable;
use App\Models\ClassSubjectRequirement;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ClassSubjectRequirementResource extends Resource
{
    protected static ?string $model = ClassSubjectRequirement::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-presentation-chart-line';

    protected static string|\UnitEnum|null $navigationGroup = 'Akademik';

    protected static ?string $navigationLabel = 'Target JP Mapel';

    protected static ?string $modelLabel = 'Target JP';

    protected static ?string $pluralModelLabel = 'Target JP';

    protected static ?int $navigationSort = 8;

    public static function form(Schema $schema): Schema
    {
        return ClassSubjectRequirementForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ClassSubjectRequirementsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListClassSubjectRequirements::route('/'),
            'create' => CreateClassSubjectRequirement::route('/create'),
            'edit' => EditClassSubjectRequirement::route('/{record}/edit'),
        ];
    }
}
