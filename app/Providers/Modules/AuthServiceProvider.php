<?php

namespace App\Providers\Modules;

use Illuminate\Support\ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        $this->loadRoutesFrom(
            base_path('Modules/Auth/routes/api.php')
        );
    }
}
