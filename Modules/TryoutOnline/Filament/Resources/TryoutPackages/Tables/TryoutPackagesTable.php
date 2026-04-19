<?php

namespace Modules\TryoutOnline\Filament\Resources\TryoutPackages\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Tables\Filters\SelectFilter;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Storage;
use Filament\Forms\Components\FileUpload as FormFileUpload;
use Maatwebsite\Excel\Facades\Excel;
use Modules\TryoutOnline\Imports\QuestionsImport;
use Modules\TryoutOnline\Exports\TemplateQuestionExport;
use Barryvdh\DomPDF\Facade\Pdf;

class TryoutPackagesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('subject.name')
                    ->label('Mapel')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('warning'),
                TextColumn::make('title')
                    ->label('Judul Paket')
                    ->searchable()
                    ->sortable()
                    ->wrap(),
                TextColumn::make('access_code')
                    ->label('Kode Akses')
                    ->searchable()
                    ->sortable()
                    ->copyable()
                    ->copyMessage('Kode akses disalin')
                    ->badge()
                    ->color(fn($state) => $state ? 'success' : 'gray'),
                TextColumn::make('teacher.name')
                    ->label('Guru')
                    ->sortable()
                    ->badge()
                    ->color('primary'),
                TextColumn::make('questions_count')
                    ->label('Jumlah Soal')
                    ->counts('questions')
                    ->badge()
                    ->color('info')
                    ->sortable(),
                TextColumn::make('duration_minutes')
                    ->label('Durasi')
                    ->suffix(' menit')
                    ->sortable(),
                TextColumn::make('passing_grade')
                    ->label('Passing Grade')
                    ->suffix('%')
                    ->sortable(),
                TextColumn::make('user_tryouts_count')
                    ->label('Peserta')
                    ->counts('userTryouts')
                    ->badge()
                    ->color('success')
                    ->sortable(),
                IconColumn::make('is_active')
                    ->label('Status')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger'),
                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->label('Diperbarui')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('subject_id')
                    ->label('Mata Pelajaran')
                    ->relationship('subject', 'name')
                    ->searchable()
                    ->preload(),
                SelectFilter::make('is_active')
                    ->label('Status')
                    ->options([
                        '1' => 'Aktif',
                        '0' => 'Tidak Aktif',
                    ]),
            ])
            ->recordActions([
                EditAction::make(),
                Action::make('importQuestions')
                    ->label('Impor Soal')
                    ->icon('heroicon-o-document-plus')
                    ->color('success')
                    ->form([
                        FormFileUpload::make('attachment')
                            ->label('File Excel/CSV')
                            ->required()
                            ->disk('local')
                            ->directory('temp-imports')
                    ])
                    ->action(function (array $data, $record) {
                        $file = Storage::disk('local')->path($data['attachment']);
                        
                        try {
                            Excel::import(new QuestionsImport($record->id), $file);
                            
                            Notification::make()
                                ->title('Berhasil mengimpor soal ke ' . $record->title)
                                ->success()
                                ->send();
                        } catch (\Exception $e) {
                            Notification::make()
                                ->title('Gagal mengimpor soal')
                                ->body($e->getMessage())
                                ->danger()
                                ->send();
                        }
                    }),
                Action::make('downloadPdf')
                    ->label('Download PDF')
                    ->icon('heroicon-o-document-arrow-down')
                    ->color('info')
                    ->action(function ($record) {
                        $pdf = Pdf::loadView('tryout-online::pdf.tryout-package', [
                            'package' => $record->load(['questions.options', 'subject']),
                        ]);
                        
                        return response()->streamDownload(function () use ($pdf) {
                            echo $pdf->output();
                        }, $record->title . '.pdf');
                    }),
                DeleteAction::make(),
            ])
            ->headerActions([
                Action::make('downloadTemplate')
                    ->label('Template Excel')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('gray')
                    ->action(function () {
                        return Excel::download(new TemplateQuestionExport, 'template_impor_soal.xlsx');
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->emptyStateHeading('Belum ada paket try out')
            ->emptyStateDescription('Buat paket try out pertama untuk memulai')
            ->emptyStateIcon('heroicon-o-document-text');
    }
}
