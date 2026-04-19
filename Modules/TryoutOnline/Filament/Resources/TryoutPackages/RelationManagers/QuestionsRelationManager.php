<?php

namespace Modules\TryoutOnline\Filament\Resources\TryoutPackages\RelationManagers;

use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Maatwebsite\Excel\Facades\Excel;
use Modules\TryoutOnline\Imports\QuestionsImport;
use Modules\TryoutOnline\Exports\TemplateQuestionExport;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Storage;
use Filament\Forms\Components\FileUpload as FormFileUpload;


class QuestionsRelationManager extends RelationManager
{
    protected static string $relationship = 'questions';

    protected static ?string $title = 'Soal-Soal';

    protected static ?string $modelLabel = 'Soal';

    protected static ?string $pluralModelLabel = 'Soal';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Pertanyaan & Pembahasan')
                    ->schema([
                        RichEditor::make('question_text')
                            ->label('Teks Pertanyaan')
                            ->required()
                            ->columnSpanFull()
                            ->toolbarButtons([
                                'bold', 'italic', 'strike', 'link', 'bulletList', 'orderedList', 
                                'h2', 'h3', 'codeBlock', 'blockquote', 'undo', 'redo', 'table',
                            ]),
                        RichEditor::make('explanation')
                            ->label('Pembahasan (Penjelasan Jawaban)')
                            ->placeholder('Masukkan penjelasan jawaban di sini...')
                            ->columnSpanFull()
                            ->toolbarButtons([
                                'bold', 'italic', 'bulletList', 'orderedList', 'table',
                            ]),
                    ])
                    ->columns(1)
                    ->columnSpanFull(),

                Section::make('Pengaturan & Media')
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                TextInput::make('order_number')
                                    ->label('No. Urut')
                                    ->numeric()
                                    ->default(fn () => $this->getOwnerRecord()->questions()->count() + 1)
                                    ->required(),
                                TextInput::make('points')
                                    ->label('Poin')
                                    ->helperText('Bobot nilai soal ini')
                                    ->numeric()
                                    ->default(5)
                                    ->required(),
                            ]),
                        FileUpload::make('question_image')
                            ->label('Gambar Soal (Opsional)')
                            ->image()
                            ->disk('public')
                            ->directory('tryout-questions')
                            ->imageEditor()
                            ->columnSpanFull(),
                    ])
                    ->collapsible(),

                Section::make('Pilihan Jawaban')
                    ->description('Tambahkan pilihan jawaban dan tandai jawaban yang benar')
                    ->schema([
                        Repeater::make('options')
                            ->relationship()
                            ->label('')
                            ->schema([
                                Grid::make(12)
                                    ->schema([
                                        TextInput::make('option_text')
                                            ->label('Teks Jawaban')
                                            ->required()
                                            ->columnSpan(9),
                                        Toggle::make('is_correct')
                                            ->label('Benar?')
                                            ->inline(false)
                                            ->columnSpan(3),
                                    ]),
                            ])
                            ->defaultItems(4)
                            ->minItems(1)
                            ->maxItems(10)
                            ->reorderable()
                            ->reorderableWithDragAndDrop()
                            ->collapsible()
                            ->itemLabel(function (array $state, $uuid, $component): ?string {
                                $labels = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J'];
                                $index = $component ? array_search($uuid, array_keys($component->getState() ?? [])) : false;
                                if ($index === false) return 'Pilihan Jawaban';
                                $label = $labels[$index] ?? ($index + 1);
                                return "Opsi {$label}: " . ($state['option_text'] ?? '...');
                            })
                            ->addActionLabel('Tambah Pilihan')
                            ->mutateRelationshipDataBeforeCreateUsing(function (array $data, $record): array {
                                $data['order_number'] = $data['order_number'] ?? ($record->options()->count() + 1);
                                return $data;
                            }),
                    ]),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('question_text')
            ->defaultSort('order_number')
            ->reorderable('order_number')
            ->columns([
                TextColumn::make('order_number')
                    ->label('No')
                    ->sortable()
                    ->width(60),
                ImageColumn::make('question_image')
                    ->label('Gambar')
                    ->square(),
                TextColumn::make('question_text')
                    ->label('Pertanyaan')
                    ->html()
                    ->limit(100)
                    ->wrap()
                    ->searchable(),
                TextColumn::make('question_type')
                    ->label('Tipe')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'multiple_choice' => 'Pilihan Ganda',
                        'true_false' => 'Benar/Salah',
                        default => $state,
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'multiple_choice' => 'info',
                        'true_false' => 'warning',
                        default => 'gray',
                    }),
                TextColumn::make('options_count')
                    ->label('Opsi')
                    ->counts('options')
                    ->badge()
                    ->color('success'),
                TextColumn::make('points')
                    ->label('Poin')
                    ->badge()
                    ->color('primary'),
                IconColumn::make('has_correct_answer')
                    ->label('Jawaban Benar')
                    ->state(fn ($record) => $record->options()->where('is_correct', true)->exists())
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger'),
            ])
            ->filters([
            ])
            ->headerActions([
                CreateAction::make()
                    ->label('Tambah Soal')
                    ->modalHeading('Tambah Soal Baru')
                    ->modalWidth('4xl')
                    ->mutateFormDataUsing(function (array $data): array {
                        $data['question_type'] = 'multiple_choice';
                        return $data;
                    }),
                Action::make('downloadTemplate')
                    ->label('Template Excel')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('gray')
                    ->action(function () {
                        return Excel::download(new TemplateQuestionExport, 'template_impor_soal.xlsx');
                    }),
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
                    ->action(function (array $data) {
                        $file = Storage::disk('local')->path($data['attachment']);
                        
                        try {
                            Excel::import(new QuestionsImport($this->getOwnerRecord()->id), $file);
                            
                            Notification::make()
                                ->title('Berhasil mengimpor soal!')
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
            ])
            ->recordActions([
                EditAction::make()
                    ->modalHeading('Edit Soal')
                    ->modalWidth('4xl')
                    ->mutateFormDataUsing(function (array $data): array {
                        $data['question_type'] = $data['question_type'] ?? 'multiple_choice';
                        return $data;
                    }),
                Action::make('duplicate')
                    ->label('Duplikat')
                    ->icon('heroicon-o-document-duplicate')
                    ->color('gray')
                    ->action(function ($record) {
                        $newQuestion = $record->replicate(['options_count']);
                        $newQuestion->order_number = $this->getOwnerRecord()->questions()->max('order_number') + 1;
                        $newQuestion->save();
                        
                        // Copy images if any
                        if ($record->question_image) {
                            $oldPath = $record->question_image;
                            $newPath = 'tryout-questions/' . uniqid() . '_' . basename($oldPath);
                            Storage::disk('public')->copy($oldPath, $newPath);
                            $newQuestion->question_image = $newPath;
                            $newQuestion->save();
                        }

                        foreach ($record->options as $option) {
                            $newOption = $option->replicate();
                            $newOption->tryout_question_id = $newQuestion->id;
                            $newOption->save();
                        }

                        Notification::make()
                            ->title('Soal berhasil diduplikasi')
                            ->success()
                            ->send();
                    }),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->emptyStateHeading('Belum ada soal')
            ->emptyStateDescription('Tambahkan soal untuk paket try out ini')
            ->emptyStateIcon('heroicon-o-document-text');
    }
}
