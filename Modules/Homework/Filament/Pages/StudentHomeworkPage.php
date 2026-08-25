<?php

namespace Modules\Homework\Filament\Pages;

use Filament\Pages\Page;
use Modules\Homework\Models\Homework;
use Modules\Homework\Models\HomeworkSubmission;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Schemas\Schema;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use BackedEnum;

class StudentHomeworkPage extends Page implements HasForms
{
    use InteractsWithForms;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-pencil-square';

    protected string $view = 'homework::filament.pages.student-homework';

    protected static ?string $navigationLabel = 'Tugas Saya';

    protected static ?string $title = 'Tugas Saya';

    protected static ?string $slug = 'tugas-saya';

    public ?int $selectedHomeworkId = null;
    public ?array $data = [];

    public static function shouldRegisterNavigation(): bool
    {
        return auth()->user()->hasRole('student');
    }

    public function mount(): void
    {
        $this->form->fill();
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                FileUpload::make('submission_path')
                    ->label('Upload Foto/File Jawaban')
                    ->directory('homeworks/submissions')
                    ->image()
                    ->maxSize(10240)
                    ->required(),
                Textarea::make('note')
                    ->label('Catatan (Opsional)')
                    ->rows(3),
            ])
            ->statePath('data');
    }

    #[Computed]
    public function getHomeworksProperty()
    {
        $user = Auth::user();
        $classId = $user->currentClass()?->id;

        if (!$classId) {
            return collect();
        }

        return Homework::with(['teacher', 'classroom', 'submissions' => function ($q) use ($user) {
            $q->where('student_id', $user->id);
        }])
            ->where('class_id', $classId)
            ->orderBy('due_date', 'desc')
            ->get();
    }

    public function selectHomework($homeworkId)
    {
        $this->selectedHomeworkId = $homeworkId;
        $this->form->fill();
    }

    public function submitHomework()
    {
        $homework = Homework::find($this->selectedHomeworkId);

        if (!$homework) {
            Notification::make()
                ->title('Tugas tidak ditemukan')
                ->danger()
                ->send();
            return;
        }

        $existing = HomeworkSubmission::where('homework_id', $homework->id)
            ->where('student_id', Auth::id())
            ->first();

        if ($existing) {
            Notification::make()
                ->title('Anda sudah mengumpulkan tugas ini')
                ->warning()
                ->send();
            return;
        }

        $validated = $this->form->getState();

        HomeworkSubmission::create([
            'homework_id' => $homework->id,
            'student_id' => Auth::id(),
            'submission_path' => $validated['submission_path'],
            'note' => $validated['note'] ?? null,
        ]);

        Notification::make()
            ->title('Tugas berhasil dikumpulkan')
            ->success()
            ->send();

        $this->selectedHomeworkId = null;
        $this->form->fill();
    }

    public function cancelSubmit()
    {
        $this->selectedHomeworkId = null;
        $this->form->fill();
    }
}
