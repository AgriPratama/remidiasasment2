<?php

namespace Modules\Lowongan\App\Providers;

use Illuminate\Support\ServiceProvider;

class LowonganServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        $this->loadRoutesFrom(__DIR__.'/../../routes/web.php');
        $this->loadViewsFrom(__DIR__.'/../../resources/views', 'lowongan');
    }
}
