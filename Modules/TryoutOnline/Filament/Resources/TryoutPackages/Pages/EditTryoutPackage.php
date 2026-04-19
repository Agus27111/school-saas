<?php

namespace Modules\TryoutOnline\Filament\Resources\TryoutPackages\Pages;

use Modules\TryoutOnline\Filament\Resources\TryoutPackages\TryoutPackageResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditTryoutPackage extends EditRecord
{
    protected static string $resource = TryoutPackageResource::class;

    public function getTableQuery(): \Illuminate\Database\Eloquent\Builder
    {
        // Allow teachers to edit their own packages
        return parent::getTableQuery()->withoutGlobalScopes();
    }

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
