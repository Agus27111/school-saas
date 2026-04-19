<?php

namespace App\Filament\Manager\Resources\ScheduleSlots;

use App\Filament\Manager\Resources\ScheduleSlots\Pages\CreateScheduleSlot;
use App\Filament\Manager\Resources\ScheduleSlots\Pages\EditScheduleSlot;
use App\Filament\Manager\Resources\ScheduleSlots\Pages\ListScheduleSlots;
use App\Filament\Manager\Resources\ScheduleSlots\Schemas\ScheduleSlotForm;
use App\Filament\Manager\Resources\ScheduleSlots\Tables\ScheduleSlotsTable;
use App\Models\ScheduleSlot;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ScheduleSlotResource extends Resource
{
    protected static ?string $model = ScheduleSlot::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-clock';

    protected static string|\UnitEnum|null $navigationGroup = 'Akademik';

    protected static ?string $navigationLabel = 'Slot Waktu (JP)';

    protected static ?string $modelLabel = 'Slot Waktu';

    protected static ?string $pluralModelLabel = 'Slot Waktu';

    protected static ?int $navigationSort = 7;

    public static function form(Schema $schema): Schema
    {
        return ScheduleSlotForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ScheduleSlotsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListScheduleSlots::route('/'),
            'create' => CreateScheduleSlot::route('/create'),
            'edit' => EditScheduleSlot::route('/{record}/edit'),
        ];
    }
}
