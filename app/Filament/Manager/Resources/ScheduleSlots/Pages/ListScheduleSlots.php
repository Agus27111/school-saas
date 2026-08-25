<?php

namespace App\Filament\Manager\Resources\ScheduleSlots\Pages;

use App\Filament\Manager\Resources\ScheduleSlots\ScheduleSlotResource;
use App\Models\AcademicYear;
use App\Models\ScheduleSlot;
use Carbon\Carbon;
use Filament\Actions;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;

class ListScheduleSlots extends ListRecords
{
    protected static string $resource = ScheduleSlotResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('generateSlots')
                ->label('Generate JP Slots')
                ->icon('heroicon-o-sparkles')
                ->color('success')
                ->form([
                    Select::make('academic_year_id')
                        ->label('Tahun Ajaran')
                        ->options(fn() => AcademicYear::where('school_id', auth()->user()->school_id)->pluck('name', 'id'))
                        ->default(fn() => AcademicYear::where('is_active', true)->where('school_id', auth()->user()->school_id)->first()?->id)
                        ->required(),
                    CheckboxList::make('days')
                        ->label('Pilih Hari')
                        ->options([
                            'Senin' => 'Senin',
                            'Selasa' => 'Selasa',
                            'Rabu' => 'Rabu',
                            'Kamis' => 'Kamis',
                            'Jumat' => 'Jumat',
                            'Sabtu' => 'Sabtu',
                            'Minggu' => 'Minggu',
                        ])
                        ->columns(2)
                        ->required(),
                    TextInput::make('total_jp')
                        ->label('Jumlah JP Per Hari')
                        ->numeric()
                        ->default(10)
                        ->required(),
                    TimePicker::make('start_time')
                        ->label('Jam Mulai JP 1')
                        ->default('07:00')
                        ->required(),
                    TextInput::make('duration')
                        ->label('Durasi Per JP (Menit)')
                        ->numeric()
                        ->default(45)
                        ->required(),
                    CheckboxList::make('break_jps')
                        ->label('JP Istirahat')
                        ->options(fn($get) => array_combine(range(1, (int)$get('total_jp') ?: 10), range(1, (int)$get('total_jp') ?: 10)))
                        ->columns(5),
                ])
                ->action(function (array $data) {
                    $academicYearId = $data['academic_year_id'];
                    $days = $data['days'];
                    $totalJp = (int)$data['total_jp'];
                    $startTime = Carbon::parse($data['start_time']);
                    $duration = (int)$data['duration'];
                    $breakJps = $data['break_jps'] ?? [];

                    $createdCount = 0;
                    $skippedCount = 0;
                    $updatedCount = 0;
                    $deletedCount = 0;
                    $allGeneratedSlotIds = [];

                    foreach ($days as $day) {
                        $currentStartTime = $startTime->copy();

                        for ($i = 1; $i <= $totalJp; $i++) {
                            $currentEndTime = $currentStartTime->copy()->addMinutes($duration);

                            // Find existing (including soft deleted records)
                            $slot = ScheduleSlot::withTrashed()
                                ->where('school_id', auth()->user()->school_id)
                                ->where('academic_year_id', $academicYearId)
                                ->where('day', $day)
                                ->where('period_number', $i)
                                ->first();

                            $slotData = [
                                'school_id' => auth()->user()->school_id,
                                'academic_year_id' => $academicYearId,
                                'day' => $day,
                                'period_number' => $i,
                                'start_time' => $currentStartTime->format('H:i:s'),
                                'end_time' => $currentEndTime->format('H:i:s'),
                                'is_break' => in_array((string)$i, $breakJps),
                                'label' => in_array((string)$i, $breakJps) ? 'Istirahat' : null,
                            ];

                            if (!$slot) {
                                $newSlot = ScheduleSlot::create($slotData);
                                $allGeneratedSlotIds[] = $newSlot->id;
                                $createdCount++;
                            } elseif ($slot->trashed()) {
                                // If it was deleted, restore and update it
                                $slot->restore();
                                $slot->update($slotData);
                                $allGeneratedSlotIds[] = $slot->id;
                                $updatedCount++;
                            } else {
                                // If exists, update it
                                $slot->update($slotData);
                                $allGeneratedSlotIds[] = $slot->id;
                                $skippedCount++;
                            }

                            $currentStartTime = $currentEndTime->copy();
                        }
                    }

                    // Delete old slots that are not in the generated list for the selected days
                    $slotsToDelete = ScheduleSlot::where('academic_year_id', $academicYearId)
                        ->where('school_id', auth()->user()->school_id)
                        ->whereIn('day', $days)
                        ->whereNotIn('id', $allGeneratedSlotIds)
                        ->get();

                    foreach($slotsToDelete as $slot) {
                        $slot->forceDelete();
                        $deletedCount++;
                    }

                    Notification::make()
                        ->title('Generation Complete')
                        ->body("Created: {$createdCount}, Updated: {$updatedCount}, Skipped: {$skippedCount}, Deleted: {$deletedCount}")
                        ->success()
                        ->send();
                }),
            Actions\CreateAction::make(),
        ];
    }
}
