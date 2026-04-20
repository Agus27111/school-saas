<?php

namespace Modules\TryoutOnline\Filament\Resources;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Modules\TryoutOnline\Models\TryoutUserTryout;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Modules\TryoutOnline\Filament\Resources\TryoutResultResource\Pages\ListTryoutResults;

class TryoutResultResource extends Resource
{
    protected static ?string $model = TryoutUserTryout::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-clipboard-document-list';

    protected static string|\UnitEnum|null $navigationGroup = 'Try Out';

    protected static ?string $modelLabel = 'Hasil Try Out';

    protected static ?string $pluralModelLabel = 'Hasil Try Out';

    protected static ?string $slug = 'hasil-tryout';

    public static function canViewAny(): bool
    {
        return ! auth()->user()->hasRole('manager');
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();
        $user = Auth::user();

        if (! $user) {
            return $query->whereRaw('1 = 0');
        }

        // Include user and related school mapping
        $query->with(['user', 'tryoutPackage.subject', 'classroom'])
            ->whereHas('user', function ($q) {
                $q->whereDoesntHave('roles', function ($rq) {
                    $rq->where('name', 'teacher');
                });
            });

        $query->select('tryout_user_tryouts.*')->selectSub(
            function ($subQuery) {
                $subQuery->from('tryout_user_tryouts as ranking_tryouts')
                    ->selectRaw('COUNT(*) + 1')
                    ->whereColumn('ranking_tryouts.tryout_package_id', 'tryout_user_tryouts.tryout_package_id')
                    ->whereColumn('ranking_tryouts.class_id', 'tryout_user_tryouts.class_id')
                    ->where('ranking_tryouts.status', 'completed')
                    ->whereHas('user', function ($q) {
                        $q->whereDoesntHave('roles', function ($rq) {
                            $rq->where('name', 'teacher');
                        });
                    })
                    ->where(function ($rankingQuery) {
                        $rankingQuery->whereColumn('ranking_tryouts.total_score', '>', 'tryout_user_tryouts.total_score')
                            ->orWhere(function ($tieQuery) {
                                $tieQuery->whereColumn('ranking_tryouts.total_score', 'tryout_user_tryouts.total_score')
                                    ->where(function ($timeQuery) {
                                        $timeQuery->whereColumn('ranking_tryouts.finished_at', '<', 'tryout_user_tryouts.finished_at')
                                            ->orWhere(function ($sameTimeQuery) {
                                                $sameTimeQuery->whereColumn('ranking_tryouts.finished_at', 'tryout_user_tryouts.finished_at')
                                                    ->whereColumn('ranking_tryouts.id', '<', 'tryout_user_tryouts.id');
                                            });
                                    });
                            });
                    });
            },
            'rank_in_class'
        );

        if ($user->hasRole('teacher')) {
            // Teacher sees attempts on THEIR packages
            $query->whereHas('tryoutPackage', function ($q) use ($user) {
                $q->where('teacher_id', $user->id);
            });
        } elseif ($user->hasRole('manager')) {
            // Manager sees ALL attempts by students IN THEIR SCHOOL
            if ($user->school_id) {
                $query->whereHas('user', function ($q) use ($user) {
                    $q->where('school_id', $user->school_id);
                });
            } else {
                $query->whereRaw('1 = 0'); // Failsafe
            }
        } elseif ($user->hasRole('student')) {
            // Students can only see their own tryout attempts.
            $query->where('user_id', $user->id);
        }

        return $query;
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit(Model $record): bool
    {
        return false;
    }

    public static function canDelete(Model $record): bool
    {
        //yang bisa delet adalah super admin dan teacher
        return Auth::user()->hasRole('super_admin') || Auth::user()->hasRole('teacher');
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')
                    ->label('Siswa')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('classroom.name')
                    ->label('Kelas')
                    ->sortable()
                    ->placeholder('-'),
                TextColumn::make('tryoutPackage.title')
                    ->label('Paket TO')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('tryoutPackage.subject.name')
                    ->label('Mapel')
                    ->sortable()
                    ->badge()
                    ->color('warning')
                    ->placeholder('-'),
                TextColumn::make('rank_in_class')
                    ->label('Ranking Kelas')
                    ->sortable(query: function (Builder $query, string $direction): Builder {
                        return $query->orderByRaw("CASE WHEN status = 'completed' AND class_id IS NOT NULL THEN 0 ELSE 1 END")
                            ->orderBy('rank_in_class', $direction);
                    })
                    ->formatStateUsing(fn ($state, TryoutUserTryout $record) => $record->status === 'completed' && $record->class_id ? '#' . $state : '-'),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'in_progress' => 'warning',
                        'completed' => 'success',
                        'abandoned' => 'danger',
                        default => 'secondary',
                    }),
                TextColumn::make('total_score')
                    ->label('Nilai')
                    ->sortable()
                    ->formatStateUsing(fn($state) => number_format($state, 2)),
                TextColumn::make('started_at')
                    ->label('Mulai')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('finished_at')
                    ->label('Selesai')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('class_id')
                    ->label('Kelas')
                    ->relationship('classroom', 'name')
                    ->searchable()
                    ->preload(),
                SelectFilter::make('tryout_package_id')
                    ->label('Paket TO')
                    ->relationship('tryoutPackage', 'title')
                    ->searchable()
                    ->preload(),
                SelectFilter::make('status')
                    ->options([
                        'in_progress' => 'Sedang Berjalan',
                        'completed' => 'Selesai',
                        'abandoned' => 'Ditinggalkan',
                    ]),
            ])
            ->recordActions([

                // delete only for super admin and teacher
                DeleteAction::make()
                    ->visible(fn() => \Illuminate\Support\Facades\Auth::user()->hasRole(['super_admin', 'teacher'])),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListTryoutResults::route('/'),
        ];
    }
}
