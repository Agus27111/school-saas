<?php

return [
    App\Providers\AppServiceProvider::class,
    App\Providers\Filament\ManagerPanelProvider::class,
    App\Providers\Filament\StudentPanelProvider::class,
    App\Providers\Filament\SuperAdminPanelProvider::class,
    App\Providers\Filament\TeacherPanelProvider::class,
    Modules\TryoutOnline\TryoutOnlineServiceProvider::class,
    Modules\Tutorial\TutorialServiceProvider::class,
    Modules\Homework\Providers\HomeworkServiceProvider::class,
];
