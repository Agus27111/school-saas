<?php

namespace Modules\TryoutOnline\Filament\Resources\TryoutPackages\Schemas;

use App\Models\Subject;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class TryoutPackageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Paket')
                    ->schema([
                        Select::make('subject_id')
                            ->label('Mata Pelajaran')
                            ->options(function () {
                                $user = Auth::user();

                                if ($user->hasRole('teacher')) {
                                    $teacher = $user->teacher;
                                    if ($teacher) {
                                        return $teacher->subjects()->orderBy('name')->pluck('subjects.name', 'subjects.id');
                                    }
                                    return [];
                                }

                                return Subject::query()
                                    ->when(
                                        $user && ! $user->hasRole('super_admin') && $user->school_id,
                                        fn (Builder $query) => $query->where('school_id', $user->school_id)
                                    )
                                    ->orderBy('name')
                                    ->pluck('name', 'id');
                            })
                            ->searchable()
                            ->preload()
                            ->required(),
                        TextInput::make('title')
                            ->label('Judul Paket')
                            ->placeholder('Contoh: Try Out UTBK 2025 - Paket 1')
                            ->required()
                            ->maxLength(255),
                        Textarea::make('description')
                            ->label('Deskripsi')
                            ->placeholder('Deskripsi singkat tentang paket try out ini')
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),
                Section::make('Pengaturan Ujian')
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                TextInput::make('duration_minutes')
                                    ->label('Durasi (menit)')
                                    ->placeholder('120')
                                    ->numeric()
                                    ->minValue(1)
                                    ->maxValue(480)
                                    ->suffix('menit')
                                    ->required(),
                                TextInput::make('passing_grade')
                                    ->label('Passing Grade')
                                    ->placeholder('70')
                                    ->numeric()
                                    ->minValue(0)
                                    ->maxValue(100)
                                    ->suffix('%')
                                    ->default(70),
                                Toggle::make('is_active')
                                    ->label('Aktif')
                                    ->helperText('Paket yang aktif akan muncul di halaman try out')
                                    ->default(true)
                                    ->inline(false),
                            ]),
                        Grid::make(3)
                            ->schema([
                                TextInput::make('access_code')
                                    ->label('Kode Akses (Token)')
                                    ->placeholder('Contoh: RAHASIA123')
                                    ->helperText('Kosongkan jika tidak ingin menggunakan token'),
                                Toggle::make('is_randomized')
                                    ->label('Acak Soal')
                                    ->helperText('Urutan soal akan berbeda untuk setiap siswa')
                                    ->default(false),
                                Toggle::make('show_explanation')
                                    ->label('Tampilkan Pembahasan')
                                    ->helperText('Siswa dapat melihat pembahasan setelah selesai')
                                    ->default(true),
                            ]),
                    ]),
            ]);
    }
}
