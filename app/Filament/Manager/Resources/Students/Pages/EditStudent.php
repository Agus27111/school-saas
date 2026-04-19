<?php

namespace App\Filament\Manager\Resources\Students\Pages;

use App\Filament\Manager\Resources\Students\StudentResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

class EditStudent extends EditRecord
{
    protected static string $resource = StudentResource::class;

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $user = User::find($data['user_id']);
        if ($user) {
            $data['user'] = [
                'name' => $user->name,
                'email' => $user->email,
            ];
        }

        $data['classes'] = $this->record->classes()->pluck('classes.id')->all();

        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $userData = $data['user'];
        unset($data['user']);

        $this->rememberedClasses = $data['classes'] ?? [];
        unset($data['classes']);

        $user = User::find($this->record->user_id);
        if ($user) {
            $user->update([
                'name' => $userData['name'],
                'email' => $userData['email'],
            ]);

            if (isset($userData['password']) && filled($userData['password'])) {
                $user->update(['password' => Hash::make($userData['password'])]);
            }
        }

        return $data;
    }

    protected function afterSave(): void
    {
        $activeYear = \App\Models\AcademicYear::where('school_id', auth()->user()->school_id)
            ->where('is_active', true)
            ->first();

        if ($activeYear && isset($this->rememberedClasses)) {
            $syncData = [];
            foreach ($this->rememberedClasses as $classId) {
                $syncData[$classId] = ['academic_year_id' => $activeYear->id];
            }
            $this->record->classes()->sync($syncData);
        }
    }

    private array $rememberedClasses = [];

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}
