<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\ScheduleSlot;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class ScheduleSlotSeeder extends Seeder
{
    public function run(): void
    {
        $school_id = 1;
        $academic_year = AcademicYear::where('school_id', $school_id)
            ->where('is_active', true)
            ->first();

        if (!$academic_year) {
            $this->command->error('No active academic year found');
            return;
        }

        $days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
        $start_time = Carbon::createFromTimeString('07:00');
        $duration_minutes = 45;
        $total_jp = 8;
        $break_jps = [3, 6]; // JP ke-3 dan ke-6 adalah istirahat

        $created_count = 0;

        foreach ($days as $day) {
            $current_time = $start_time->copy();

            for ($period = 1; $period <= $total_jp; $period++) {
                $end_time = $current_time->copy()->addMinutes($duration_minutes);

                ScheduleSlot::create([
                    'school_id' => $school_id,
                    'academic_year_id' => $academic_year->id,
                    'day' => $day,
                    'period_number' => $period,
                    'start_time' => $current_time->format('H:i:s'),
                    'end_time' => $end_time->format('H:i:s'),
                    'is_break' => in_array($period, $break_jps),
                    'label' => in_array($period, $break_jps) ? 'Istirahat' : null,
                ]);

                $created_count++;
                $current_time = $end_time->copy();
            }
        }

        $this->command->info("Created {$created_count} schedule slots for {$academic_year->name}");
    }
}
