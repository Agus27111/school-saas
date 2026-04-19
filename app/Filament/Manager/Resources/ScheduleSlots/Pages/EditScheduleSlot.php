<?php

namespace App\Filament\Manager\Resources\ScheduleSlots\Pages;

use App\Filament\Manager\Resources\ScheduleSlots\ScheduleSlotResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditScheduleSlot extends EditRecord
{
    protected static string $resource = ScheduleSlotResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
