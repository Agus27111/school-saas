<?php

namespace Modules\Tutorial\Filament\Resources;

use Modules\Tutorial\Filament\Resources\Pages\CreateTutorial;
use Modules\Tutorial\Filament\Resources\Pages\EditTutorial;
use Modules\Tutorial\Filament\Resources\Pages\ListTutorials;
use Modules\Tutorial\Filament\Resources\RelationManagers\TutorialVideoRelationManager;
use Modules\Tutorial\Filament\Resources\Schemas\TutorialForm;
use Modules\Tutorial\Filament\Resources\Tables\TutorialsTable;
use Modules\Tutorial\Models\Tutorial;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class TutorialResource extends Resource
{
    protected static ?string $model = Tutorial::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string | UnitEnum | null $navigationGroup = 'Tutorial (LMS)';

    protected static ?string $modelLabel = 'Tutorial';

    protected static ?string $pluralModelLabel = 'Tutorial';

    public static function getNavigationLabel(): string
    {
        return auth()->user()->hasRole('student') ? 'Tutorial Course' : 'Buat Tutorial';
    }

    public static function canViewAny(): bool
    {
        return ! auth()->user()->hasRole('student');
    }

    public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
    {
        $query = parent::getEloquentQuery();
        $user = auth()->user();

        if ($user->hasRole('super_admin')) {
            return $query;
        }

        if ($user->hasRole('teacher')) {
            return $query->where(function ($q) use ($user) {
                $q->where('teacher_id', $user->id)
                    ->orWhereNull('teacher_id'); // Allow access to old tutorials without owner
            });
        }

        if ($user->hasRole('manager')) {
            // Managers see all tutorials in the school + orphaned ones
            return $query->where(function ($q) use ($user) {
                $q->whereHas('teacher', function ($sub) use ($user) {
                    $sub->where('school_id', $user->school_id);
                })->orWhereNull('teacher_id');
            });
        }

        if ($user->hasRole('student')) {
            // Students see active tutorials from their school
            return $query->where('is_active', true)
                ->whereHas('teacher', function ($q) use ($user) {
                    $q->where('school_id', $user->school_id);
                });
        }

        return $query;
    }

    public static function canCreate(): bool
    {
        return auth()->user()->hasAnyRole(['super_admin', 'teacher']);
    }

    public static function canEdit(\Illuminate\Database\Eloquent\Model $record): bool
    {
        $user = auth()->user();
        if ($user->hasRole('super_admin')) return true;
        if ($user->hasRole('teacher')) {
            // Allow if teacher owns it OR if it has no owner yet (to allow claiming old data)
            return $record->teacher_id === $user->id || $record->teacher_id === null;
        }
        return false;
    }

    public static function canDelete(\Illuminate\Database\Eloquent\Model $record): bool
    {
        return static::canEdit($record);
    }

    public static function mutateFormDataBeforeSave(array $data): array
    {
        // Auto-assign owner if the tutorial was orphaned
        if (auth()->user()->hasRole('teacher') && ! (isset($data['teacher_id']) && $data['teacher_id'])) {
            $data['teacher_id'] = auth()->id();
        }
        return $data;
    }

    public static function mutateFormDataBeforeCreate(array $data): array
    {
        if (auth()->user()->hasRole('teacher')) {
            $data['teacher_id'] = auth()->id();
        }
        return $data;
    }

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return TutorialForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TutorialsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\TutorialVideoRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListTutorials::route('/'),
            'create' => CreateTutorial::route('/create'),
            'view' => \Modules\Tutorial\Filament\Resources\Pages\ViewTutorial::route('/{record}'),
            'edit' => EditTutorial::route('/{record}/edit'),
        ];
    }

    public static function getUrl(?string $name = null, array $parameters = [], bool $isAbsolute = true, ?string $panel = null, ?\Illuminate\Database\Eloquent\Model $tenant = null, bool $shouldGuessMissingParameters = false, ?string $configuration = null): string
    {
        if ($name === 'video-view') {
            $tutorialId = $parameters['tutorial'] ?? $parameters[0] ?? null;
            $panelPath = $panel ?? \Filament\Facades\Filament::getCurrentPanel()->getPath();
            return url("{$panelPath}/tutorial-video-view?tutorial=" . $tutorialId);
        }
        
        return parent::getUrl($name, $parameters, $isAbsolute, $panel, $tenant, $shouldGuessMissingParameters, $configuration);
    }
}
