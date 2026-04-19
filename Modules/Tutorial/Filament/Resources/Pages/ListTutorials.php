<?php

namespace Modules\Tutorial\Filament\Resources\Pages;

use Modules\Tutorial\Filament\Resources\TutorialResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTutorials extends ListRecords
{
    protected static string $resource = TutorialResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
