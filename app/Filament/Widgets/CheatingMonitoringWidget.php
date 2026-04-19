<?php

namespace App\Filament\Widgets;

use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Support\Facades\Auth;
use Modules\TryoutOnline\Models\TryoutCheatingLog;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\DeleteAction;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;

class CheatingMonitoringWidget extends BaseWidget
{
    protected static ?string $heading = 'Monitoring Kecurangan (Real-time)';

    protected static ?int $sort = 3;

    protected int | string | array $columnSpan = 'full';

    public static function canView(): bool
    {
        return Auth::user()?->hasAnyRole(['teacher', 'super_admin']) ?? false;
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(
                TryoutCheatingLog::query()
                    ->with(['tryoutUserTryout.user', 'tryoutUserTryout.tryoutPackage'])
                    ->whereHas('tryoutUserTryout.tryoutPackage', function ($query) {
                        $user = Auth::user();
                        if ($user->hasRole('teacher')) {
                            $query->where('teacher_id', $user->id);
                        }
                    })
                    ->latest()
            )
            ->columns([
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Waktu')
                    ->dateTime('H:i:s')
                    ->description(fn ($record) => $record->created_at->format('d M Y'))
                    ->sortable(),
                Tables\Columns\TextColumn::make('tryoutUserTryout.user.name')
                    ->label('Siswa')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('tryoutUserTryout.tryoutPackage.title')
                    ->label('Paket Try Out')
                    ->limit(30),
                Tables\Columns\TextColumn::make('reason')
                    ->label('Pelanggaran')
                    ->badge()
                    ->color('danger')
                    ->wrap(),
            ])
            //ada aksi untuk hapus 
            // ->actions([
            //     DeleteAction::make(),
                
            //     EditAction::make()
            //         ->form([
            //             TextInput::make('reason')
            //                 ->label('Alasan Pelanggaran')
            //                 ->required(),
            //         ]),
            // ])
            ->filters([
                SelectFilter::make('package')
                    ->label('Paket Tryout')
                    ->relationship('tryoutUserTryout.tryoutPackage', 'title', function (Builder $query) {
                        $user = Auth::user();
                        if ($user->hasRole('teacher')) {
                            $query->where('teacher_id', $user->id);
                        }
                    })
                    ->searchable()
                    ->preload(),
                SelectFilter::make('class')
                    ->label('Kelas')
                    ->relationship('tryoutUserTryout.classroom', 'name')
                    ->searchable()
                    ->preload(),
            ])
            ->poll('10s')
            ->emptyStateHeading('Belum ada kecurangan terdeteksi')
            ->emptyStateDescription('Sistem akan memantau aktivitas siswa secara real-time.');
    }
}
