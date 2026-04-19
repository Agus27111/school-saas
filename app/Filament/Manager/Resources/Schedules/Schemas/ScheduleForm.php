<?php

namespace App\Filament\Manager\Resources\Schedules\Schemas;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\ScheduleSlot;

class ScheduleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                \Filament\Schemas\Components\Section::make('Informasi Jadwal')
                    ->schema([
                        \Filament\Schemas\Components\Grid::make(2)
                            ->schema([
                                \Filament\Forms\Components\Select::make('academic_year_id')
                                    ->label('Tahun Ajaran')
                                    ->relationship('academicYear', 'name')
                                    ->searchable()
                                    ->preload()
                                    ->required()
                                    ->live(),
                                \Filament\Forms\Components\Select::make('schedule_slot_id')
                                    ->label('Pilih Slot JP')
                                    ->options(function (Get $get) {
                                        $ayId = $get('academic_year_id');
                                        if (!$ayId) return [];

                                        return ScheduleSlot::where('academic_year_id', $ayId)
                                            ->orderBy('day')
                                            ->orderBy('period_number')
                                            ->get()
                                            ->mapWithKeys(fn($slot) => [
                                                $slot->id => "{$slot->day} - JP {$slot->period_number} (" . 
                                                    ($slot->start_time ? $slot->start_time->format('H:i') : '--:--') . ") " . 
                                                    ($slot->label ? "- {$slot->label}" : ""),
                                            ]);
                                    })
                                    ->searchable()
                                    ->preload()
                                    ->live()
                                    ->afterStateUpdated(function (Set $set, $state) {
                                        if (!$state) return;

                                        $slot = ScheduleSlot::find($state);
                                        if ($slot) {
                                            $set('day', $slot->day);
                                            $set('start_time', $slot->start_time ? $slot->start_time->format('H:i:s') : null);
                                            $set('end_time', $slot->end_time ? $slot->end_time->format('H:i:s') : null);
                                        }
                                    }),
                                \Filament\Forms\Components\Select::make('class_id')
                                    ->label('Kelas')
                                    ->relationship('classes', 'name')
                                    ->searchable()
                                    ->preload()
                                    ->required(),
                                \Filament\Forms\Components\Select::make('subject_id')
                                    ->label('Mata Pelajaran')
                                    ->relationship('subject', 'name')
                                    ->searchable()
                                    ->preload()
                                    ->required()
                                    ->live()
                                    ->afterStateUpdated(function (Set $set, $state) {
                                        if (!$state) {
                                            $set('teacher_id', null);
                                            return;
                                        }

                                        $subject = Subject::find($state);
                                        $teacherId = $subject?->teachers()->first()?->id;

                                        if ($teacherId) {
                                            $set('teacher_id', $teacherId);
                                        } else {
                                            $set('teacher_id', null);
                                        }
                                    }),
                                \Filament\Forms\Components\Select::make('teacher_id')
                                    ->label('Guru')
                                    ->options(function (Get $get) {
                                        $subjectId = $get('subject_id');
                                        
                                        $query = Teacher::query()
                                            ->with('user')
                                            ->where('school_id', auth()->user()->school_id);
                                        
                                        if ($subjectId) {
                                            $query->whereHas('subjects', function ($q) use ($subjectId) {
                                                $q->where('subjects.id', $subjectId);
                                            });
                                        }

                                        return $query->get()
                                            ->mapWithKeys(fn ($teacher) => [
                                                $teacher->id => $teacher->user?->name ?? "Guru #{$teacher->id}",
                                            ])
                                            ->all();
                                    })
                                    ->searchable()
                                    ->preload()
                                    ->required(),
                                \Filament\Forms\Components\Select::make('day')
                                    ->label('Hari')
                                    ->options([
                                        'Senin' => 'Senin',
                                        'Selasa' => 'Selasa',
                                        'Rabu' => 'Rabu',
                                        'Kamis' => 'Kamis',
                                        'Jumat' => 'Jumat',
                                        'Sabtu' => 'Sabtu',
                                        'Minggu' => 'Minggu',
                                    ])
                                    ->required(),
                                \Filament\Forms\Components\TextInput::make('room')
                                    ->label('Ruangan')
                                    ->maxLength(255),
                                \Filament\Forms\Components\TimePicker::make('start_time')
                                    ->label('Waktu Mulai')
                                    ->required(),
                                \Filament\Forms\Components\TimePicker::make('end_time')
                                    ->label('Waktu Selesai')
                                    ->required(),
                            ]),
                    ]),
            ]);
    }
}
