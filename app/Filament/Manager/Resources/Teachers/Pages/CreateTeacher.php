<?php

namespace App\Filament\Manager\Resources\Teachers\Pages;

use App\Filament\Manager\Resources\Teachers\TeacherResource;
use Filament\Resources\Pages\CreateRecord;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

class CreateTeacher extends CreateRecord
{
    protected static string $resource = TeacherResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $userData = $data['user'];
        unset($data['user']);

        $this->rememberedSubjects = $data['subjects'] ?? [];
        unset($data['subjects']);

        $user = User::create([
            'name' => $userData['name'],
            'email' => $userData['email'],
            'password' => Hash::make($userData['password']),
            'school_id' => auth()->user()->school_id,
            'is_active' => true,
        ]);

        $user->assignRole('teacher');

        $data['user_id'] = $user->id;
        $data['school_id'] = auth()->user()->school_id;

        return $data;
    }

    protected function afterCreate(): void
    {
        if (!empty($this->rememberedSubjects)) {
            $this->record->subjects()->sync($this->rememberedSubjects);
        }
    }

    private array $rememberedSubjects = [];
}
