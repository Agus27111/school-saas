<?php

namespace App\Models;

use App\Traits\HasSchool;
use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    use HasSchool;

    protected $fillable = ['school_id', 'academic_year_id', 'class_id', 'subject_id', 'teacher_id', 'schedule_slot_id', 'day', 'start_time', 'end_time', 'room'];

    protected function casts(): array
    {
        return [
            'start_time' => 'datetime',
            'end_time' => 'datetime',
        ];
    }

    public function academicYear() { return $this->belongsTo(AcademicYear::class); }
    public function classes() { return $this->belongsTo(Classes::class, 'class_id'); }
    public function subject() { return $this->belongsTo(Subject::class); }
    public function teacher() { return $this->belongsTo(Teacher::class); }
    public function slot() { return $this->belongsTo(ScheduleSlot::class, 'schedule_slot_id'); }
}
