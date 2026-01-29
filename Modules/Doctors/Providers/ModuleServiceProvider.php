<?php

namespace TypiCMS\Modules\Doctors\Providers;

use Illuminate\Foundation\AliasLoader;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use TypiCMS\Modules\Core\Facades\TypiCMS;
use TypiCMS\Modules\Core\Observers\SlugObserver;
use TypiCMS\Modules\Doctors\Composers\SidebarViewComposer;
use TypiCMS\Modules\Doctors\Facades\Doctors;
use TypiCMS\Modules\Doctors\Models\Doctor;

class ModuleServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/doctors.php', 'typicms.modules.doctors');

        $this->loadRoutesFrom(__DIR__ . '/../routes/doctors.php');

        $this->loadViewsFrom(resource_path('views'), 'doctors');

        AliasLoader::getInstance()->alias('Doctors', Doctors::class);

        // Observers
        Doctor::observe(new SlugObserver());

        View::composer('core::admin._sidebar', SidebarViewComposer::class);

        /*
         * Add the page in the view.
         */
        View::composer('doctors::public.*', function ($view) {
            $view->page = TypiCMS::getPageLinkedToModule('doctors');
        });
    }

    public function register(): void
    {
        $this->app->bind('Doctors', Doctor::class);
    }
}
