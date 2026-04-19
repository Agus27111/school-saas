<?php

namespace App\Filament\Manager\Resources\Students\Pages;

use App\Filament\Manager\Resources\Students\StudentResource;
use Filament\Resources\Pages\CreateRecord;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

class CreateStudent extends CreateRecord
{
    protected static string $resource = StudentResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $userData = $data['user'];
        unset($data['user']);

        $this->rememberedClasses = $data['classes'] ?? [];
        unset($data['classes']);

        $user = User::create([
            'name' => $userData['name'],
            'email' => $userData['email'],
            'password' => Hash::make($userData['password']),
            'school_id' => auth()->user()->school_id,
            'is_active' => true,
        ]);

        $user->assignRole('student');

        $data['user_id'] = $user->id;
        $data['school_id'] = auth()->user()->school_id;

        return $data;
    }

    protected function afterCreate(): void
    {
        $activeYear = \App\Models\AcademicYear::where('school_id', auth()->user()->school_id)
            ->where('is_active', true)
            ->first();

        if ($activeYear && !empty($this->rememberedClasses)) {
            $syncData = [];
            foreach ($this->rememberedClasses as $classId) {
                $syncData[$classId] = ['academic_year_id' => $activeYear->id];
            }
            $this->record->classes()->sync($syncData);
        }
    }

    private array $rememberedClasses = [];
}
