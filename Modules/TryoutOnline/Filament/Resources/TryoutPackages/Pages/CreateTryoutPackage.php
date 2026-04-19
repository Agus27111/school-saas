<?php

namespace Modules\TryoutOnline\Filament\Resources\TryoutPackages\Pages;

use Modules\TryoutOnline\Filament\Resources\TryoutPackages\TryoutPackageResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateTryoutPackage extends CreateRecord
{
    protected static string $resource = TryoutPackageResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $user = Auth::user();
        if ($user?->hasRole('teacher')) {
            $data['teacher_id'] = $user->id;
        }

        return $data;
    }

    public function getTableQuery(): \Illuminate\Database\Eloquent\Builder
    {
        // Allow access to create page for authorized users (permissions handle the rest)
        return parent::getTableQuery()->withoutGlobalScopes();
    }
}
