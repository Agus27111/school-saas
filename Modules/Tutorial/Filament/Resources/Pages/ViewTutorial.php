<?php

namespace Modules\Tutorial\Filament\Resources\Pages;

use Modules\Tutorial\Filament\Resources\TutorialResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewTutorial extends ViewRecord
{
    protected static string $resource = TutorialResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
