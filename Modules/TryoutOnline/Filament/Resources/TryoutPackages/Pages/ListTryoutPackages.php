<?php

namespace Modules\TryoutOnline\Filament\Resources\TryoutPackages\Pages;

use Modules\TryoutOnline\Filament\Resources\TryoutPackages\TryoutPackageResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTryoutPackages extends ListRecords
{
    protected static string $resource = TryoutPackageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
