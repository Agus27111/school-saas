<?php

namespace App\Filament\Manager\Resources\ClassSubjectRequirements\Pages;

use App\Filament\Manager\Resources\ClassSubjectRequirements\ClassSubjectRequirementResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use App\Models\Teacher;
use App\Models\ClassSubjectRequirement;
use Filament\Notifications\Notification;

class EditClassSubjectRequirement extends EditRecord
{
    protected static string $resource = ClassSubjectRequirementResource::class;

    protected function afterSave(): void
    {
        $record = $this->record;
        
        if (!$record->teacher_id) return;

        $teacher = Teacher::with('user')->find($record->teacher_id);
        
        if ($teacher) {
            $totalLoad = ClassSubjectRequirement::where('teacher_id', $record->teacher_id)
                ->where('academic_year_id', $record->academic_year_id)
                ->sum('weekly_jp');

            if ($totalLoad > $teacher->max_jp_weekly) {
                Notification::make()
                    ->title('Peringatan: Beban Guru Berlebih')
                    ->body("{$teacher->user?->name} melampaui batas JP mingguan ({$totalLoad}/{$teacher->max_jp_weekly} JP).")
                    ->warning()
                    ->persistent()
                    ->send();
            }
        }
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
