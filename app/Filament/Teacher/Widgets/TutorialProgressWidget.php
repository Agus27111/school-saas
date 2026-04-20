<?php

namespace App\Filament\Teacher\Widgets;

use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Tutorial\Models\Tutorial;
use Modules\Tutorial\Models\TutorialVideoView;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use App\Models\User;
use App\Models\Classes;
use App\Models\AcademicYear;
use Filament\Tables\Filters\SelectFilter;

class TutorialProgressWidget extends BaseWidget
{
    protected static ?string $heading = 'Progres Menonton Tutorial';

    protected static ?int $sort = 4;

    protected int | string | array $columnSpan = 'full';

    public static function canView(): bool
    {
        return Auth::user()?->hasRole('teacher') ?? false;
    }

    public function table(Table $table): Table
    {
        $teacherId = Auth::id();
        $activeAcademicYearId = AcademicYear::where('is_active', true)->value('id');

        $subquery = TutorialVideoView::query()
            ->join('tutorial_videos', 'tutorial_video_views.tutorial_video_id', '=', 'tutorial_videos.id')
            ->join('tutorials', 'tutorial_videos.tutorial_id', '=', 'tutorials.id')
            ->join('users', 'tutorial_video_views.user_id', '=', 'users.id')
            ->leftJoin('students', 'users.id', '=', 'students.user_id')
            ->leftJoin('class_students', function ($join) use ($activeAcademicYearId) {
                $join->on('students.id', '=', 'class_students.student_id')
                    ->where('class_students.academic_year_id', '=', $activeAcademicYearId);
            })
            ->leftJoin('classes', 'class_students.class_id', '=', 'classes.id')
            ->where('tutorials.teacher_id', $teacherId)
            ->select(
                'tutorial_video_views.user_id',
                'tutorial_videos.tutorial_id',
                'users.name as student_name',
                'users.photo as student_photo',
                'tutorials.name as tutorial_name',
                'classes.id as class_id',
                'classes.name as class_name',
            )
            ->selectRaw('MAX(tutorial_video_views.id) as id')
            ->selectRaw('MAX(tutorial_video_views.updated_at) as last_activity')
            ->selectRaw('
                (SELECT COUNT(*) FROM tutorial_video_views AS tvv 
                 JOIN tutorial_videos AS tv ON tvv.tutorial_video_id = tv.id 
                 WHERE tvv.user_id = tutorial_video_views.user_id 
                 AND tv.tutorial_id = tutorial_videos.tutorial_id 
                 AND tvv.is_completed = 1) as completed_count
            ')
            ->selectRaw('
                (SELECT COUNT(*) FROM tutorial_videos AS tv 
                 WHERE tv.tutorial_id = tutorial_videos.tutorial_id) as total_count
            ')
            ->groupBy(
                'tutorial_video_views.user_id', 
                'tutorial_videos.tutorial_id', 
                'users.name', 
                'users.photo', 
                'tutorials.name',
                'classes.id',
                'classes.name'
            );

        $query = TutorialVideoView::query()
            ->fromSub($subquery, 'tutorial_progress_summary');

        $query->getModel()->setTable('tutorial_progress_summary');

        return $table
            ->query($query)
            ->columns([
                ImageColumn::make('student_photo')
                    ->label('')
                    ->circular()
                    ->defaultImageUrl(fn ($record) => 'https://ui-avatars.com/api/?name=' . urlencode($record->student_name) . '&color=FFFFFF&background=020617'),
                
                TextColumn::make('student_name')
                    ->label('Siswa')
                    ->searchable()
                    ->sortable()
                    ->description(fn ($record) => 'Dilihat terakhir: ' . \Carbon\Carbon::parse($record->last_activity)->diffForHumans()),

                TextColumn::make('tutorial_name')
                    ->label('Tutorial')
                    ->searchable()
                    ->limit(40),

                TextColumn::make('progress')
                    ->label('Progres')
                    ->state(fn ($record) => $record->total_count > 0 ? (int) (($record->completed_count / $record->total_count) * 100) : 0)
                    ->formatStateUsing(fn ($state) => $state . '%')
                    ->badge()
                    ->color(fn (int $state): string => match (true) {
                        $state >= 100 => 'success',
                        $state >= 50 => 'warning',
                        default => 'danger',
                    })
                    ->description(fn ($record) => "{$record->completed_count} / {$record->total_count} video selesai"),

                // Progress Bar Visualization using raw HTML in a view or a custom column
                Tables\Columns\ViewColumn::make('progress_bar')
                    ->label('Visual')
                    ->view('filament.tables.columns.progress-bar')
                    ->state(fn ($record) => $record->total_count > 0 ? (int) (($record->completed_count / $record->total_count) * 100) : 0),
            ])
            ->filters([
                SelectFilter::make('class_id')
                    ->label('Filter Kelas')
                    ->options(fn () => Classes::whereHas('academicYear', fn ($q) => $q->where('is_active', true))->pluck('name', 'id'))
                    ->query(fn ($query, $data) => $query->when($data['value'], fn ($q) => $q->where('class_id', $data['value']))),
                
                SelectFilter::make('tutorial_id')
                    ->label('Filter Tutorial')
                    ->options(fn () => Tutorial::where('teacher_id', Auth::id())->pluck('name', 'id'))
                    ->query(fn ($query, $data) => $query->when($data['value'], fn ($q) => $q->where('tutorial_id', $data['value']))),
            ])
            ->defaultSort('last_activity', 'desc')
            ->emptyStateHeading('Belum ada siswa yang menonton tutorial Anda')
            ->emptyStateDescription('Pastikan tutorial Anda sudah dipublikasikan kepada siswa.');
    }
}
