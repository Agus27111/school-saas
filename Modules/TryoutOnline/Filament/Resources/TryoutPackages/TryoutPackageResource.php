<?php

namespace Modules\TryoutOnline\Filament\Resources\TryoutPackages;

use Modules\TryoutOnline\Filament\Resources\TryoutPackages\Pages\CreateTryoutPackage;
use Modules\TryoutOnline\Filament\Resources\TryoutPackages\Pages\EditTryoutPackage;
use Modules\TryoutOnline\Filament\Resources\TryoutPackages\Pages\ListTryoutPackages;
use Modules\TryoutOnline\Filament\Resources\TryoutPackages\RelationManagers\QuestionsRelationManager;
use Modules\TryoutOnline\Filament\Resources\TryoutPackages\Schemas\TryoutPackageForm;
use Modules\TryoutOnline\Filament\Resources\TryoutPackages\Tables\TryoutPackagesTable;
use Modules\TryoutOnline\Models\TryoutPackage;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class TryoutPackageResource extends Resource
{
    protected static ?string $model = TryoutPackage::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string | UnitEnum | null $navigationGroup = 'Try Out';

    protected static ?string $modelLabel = 'Paket Try Out';

    protected static ?string $pluralModelLabel = 'Paket Try Out';

    protected static ?string $navigationLabel = 'Paket Try Out';

    /**
     * Scope the resource query based on which panel is active/user roles.
     * - teacher panel: only show packages owned by the logged-in teacher
     * - manager panel: show packages from teachers in the same school
     * - student panel: implicitly the same logic (if they access it directly)
     * - super_admin: show all packages
     */
    public static function canViewAny(): bool
    {
        return ! Auth::user()->hasRole('student');
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();

        $user = Auth::user();

        if ($user->hasRole('super_admin')) {
            // Super admins can see everything
            return $query;
        }

        if ($user->hasRole('teacher')) {
            // Teachers can only see their own packages
            $query->where('teacher_id', $user->id);
        } elseif ($user->hasRole('manager') || $user->hasRole('student')) {
            // Managers and Students can see packages belonging to teachers in their school
            if ($user->school_id) {
                $query->whereHas('teacher', function ($q) use ($user) {
                    $q->where('school_id', $user->school_id);
                });
            } else {
                // Empty result if user shouldn't see anything without a school
                $query->whereRaw('1 = 0');
            }
        }

        return $query;
    }

    public static function canCreate(): bool
    {
        return Auth::user()->hasAnyRole(['super_admin', 'teacher']);
    }

    public static function canEdit(Model $record): bool
    {
        $user = Auth::user();
        if ($user->hasRole('super_admin')) {
            return true;
        }
        if ($user->hasRole('teacher')) {
            return $record->teacher_id === $user->id;
        }
        return false;
    }

    public static function canDelete(Model $record): bool
    {
        $user = Auth::user();
        if ($user->hasRole('super_admin')) {
            return true;
        }
        if ($user->hasRole('teacher')) {
            return $record->teacher_id === $user->id;
        }
        return false;
    }

    /**
     * Auto-assign teacher_id when a teacher creates a package.
     */
    public static function mutateFormDataBeforeCreate(array $data): array
    {
        $user = Auth::user();
        if ($user?->hasRole('teacher')) {
            $data['teacher_id'] = $user->id;
        }

        return $data;
    }

    public static function form(Schema $schema): Schema
    {
        return TryoutPackageForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TryoutPackagesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            QuestionsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListTryoutPackages::route('/'),
            'create' => CreateTryoutPackage::route('/create'),
            'edit' => EditTryoutPackage::route('/{record}/edit'),
        ];
    }
}
