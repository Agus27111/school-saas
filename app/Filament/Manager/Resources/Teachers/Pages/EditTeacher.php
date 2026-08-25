<?php

namespace App\Filament\Manager\Resources\Teachers\Pages;

use App\Filament\Manager\Resources\Teachers\TeacherResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

class EditTeacher extends EditRecord
{
    protected static string $resource = TeacherResource::class;

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $user = User::find($data['user_id']);
        if ($user) {
            $data['user'] = [
                'name' => $user->name,
                'email' => $user->email,
            ];
        }

        $data['subjects'] = $this->record->subjects->pluck('id')->toArray();

        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $userData = $data['user'] ?? [];
        unset($data['user']);

        $this->rememberedSubjects = $data['subjects'] ?? [];
        unset($data['subjects']);

        $user = User::find($this->record->user_id);
        if ($user) {
            $user->update([
                'name' => $userData['name'] ?? $user->name,
                'email' => $userData['email'] ?? $user->email,
            ]);

            if (isset($userData['password']) && filled($userData['password'])) {
                $user->update(['password' => Hash::make($userData['password'])]);
            }
        }

        return $data;
    }

    protected function afterSave(): void
    {
        if (isset($this->rememberedSubjects)) {
            $this->record->subjects()->sync($this->rememberedSubjects);
        }
    }

    private array $rememberedSubjects = [];

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}
