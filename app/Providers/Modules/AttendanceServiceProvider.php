<?php

namespace App\Providers\Modules;

use Illuminate\Support\ServiceProvider;

class AttendanceServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        $this->loadRoutesFrom(
            base_path('Modules/Attendance/routes/api.php')
        );
    }
}
