<?php

namespace App\Filament\Manager\Resources\Schedules\Pages;

use App\Filament\Manager\Resources\Schedules\ScheduleResource;
use App\Filament\Manager\Resources\Schedules\Tables\SchedulesTable;
use App\Models\AcademicYear;
use App\Models\ClassSubjectRequirement;
use App\Models\Schedule;
use App\Models\ScheduleSlot;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class ListSchedules extends ListRecords
{
    protected static string $resource = ScheduleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('generateSchedule')
                ->label('Auto-Generate Schedule')
                ->icon('heroicon-o-sparkles')
                ->color('primary')
                ->requiresConfirmation()
                ->modalHeading('Generate Jadwal Otomatis')
                ->modalDescription('Ini akan menghapus jadwal yang ada untuk tahun ajaran aktif dan membuat yang baru berdasarkan target JP. Lanjutkan?')
                ->action(function () {
                    $schoolId = auth()->user()->school_id;
                    $academicYear = AcademicYear::where('school_id', $schoolId)->where('is_active', true)->first();

                    if (!$academicYear) {
                        Notification::make()->title('Error')->body('Tahun ajaran aktif tidak ditemukan.')->danger()->send();
                        return;
                    }

                    DB::transaction(function () use ($schoolId, $academicYear) {
                        // 1. Bersihkan jadwal lama untuk tahun ajaran ini
                        Schedule::where('school_id', $schoolId)
                            ->where('academic_year_id', $academicYear->id)
                            ->delete();

                        // 2. Ambil semua kebutuhan JP
                        $requirements = ClassSubjectRequirement::where('school_id', $schoolId)
                            ->where('academic_year_id', $academicYear->id)
                            ->where('weekly_jp', '>', 0)
                            ->whereNotNull('teacher_id')
                            ->get()
                            ->shuffle();

                        // 3. Ambil semua slot waktu (JP) yang tersedia
                        $slots = ScheduleSlot::where('school_id', $schoolId)
                            ->where('academic_year_id', $academicYear->id)
                            ->inRandomOrder() // Gunakan random agar tidak monoton
                            ->get();

                        $successCount = 0;
                        $failCount = 0;

                        // Gunakan array untuk melacak slot yang sudah terpakai oleh guru atau kelas
                        // Format: [day_period_number => [class_ids => [], teacher_ids => []]]
                        $busySlots = [];

                        foreach ($requirements as $req) {
                            $jpRemaining = $req->weekly_jp;
                            
                            foreach ($slots as $slot) {
                                if ($jpRemaining <= 0) break;

                                $slotKey = "{$slot->day}_{$slot->period_number}";
                                
                                if (!isset($busySlots[$slotKey])) {
                                    $busySlots[$slotKey] = ['classes' => [], 'teachers' => []];
                                }

                                // Cek Konflik:
                                if (in_array($req->class_id, $busySlots[$slotKey]['classes']) || 
                                    in_array($req->teacher_id, $busySlots[$slotKey]['teachers'])) {
                                    continue;
                                }

                                // Jika tidak ada konflik, buat jadwal
                                Schedule::create([
                                    'school_id' => $schoolId,
                                    'academic_year_id' => $academicYear->id,
                                    'class_id' => $req->class_id,
                                    'subject_id' => $req->subject_id,
                                    'teacher_id' => $req->teacher_id,
                                    'schedule_slot_id' => $slot->id,
                                    'day' => $slot->day,
                                    'start_time' => $slot->start_time,
                                    'end_time' => $slot->end_time,
                                ]);

                                $busySlots[$slotKey]['classes'][] = $req->class_id;
                                $busySlots[$slotKey]['teachers'][] = $req->teacher_id;

                                $jpRemaining--;
                                $successCount++;
                            }

                            if ($jpRemaining > 0) {
                                $failCount += $jpRemaining;
                            }
                        }

                        Notification::make()
                            ->title('Generation Complete')
                            ->body("Berhasil men-generate {$successCount} slot jadwal. " . ($failCount > 0 ? "Gagal menempatkan {$failCount} JP karena konflik." : ""))
                            ->success($failCount == 0)
                            ->warning($failCount > 0)
                            ->send();
                    });
                }),
            CreateAction::make()->label('Tambah Jadwal'),
        ];
    }

    public function getTabs(): array
    {
        return [
            'semua' => Tab::make('Semua'),

            'senin' => Tab::make('Senin')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('day', 'Senin')),

            'selasa' => Tab::make('Selasa')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('day', 'Selasa')),

            'rabu' => Tab::make('Rabu')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('day', 'Rabu')),

            'kamis' => Tab::make('Kamis')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('day', 'Kamis')),

            'jumat' => Tab::make('Jumat')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('day', 'Jumat')),
        ];
    }

    public function table(\Filament\Tables\Table $table): \Filament\Tables\Table
    {
        return SchedulesTable::configure($table);
    }
}