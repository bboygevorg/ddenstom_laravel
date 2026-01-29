<?php

namespace TypiCMS\Modules\Services\Providers;

use Illuminate\Foundation\AliasLoader;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use TypiCMS\Modules\Core\Facades\TypiCMS;
use TypiCMS\Modules\Core\Observers\SlugObserver;
use TypiCMS\Modules\Services\Composers\SidebarViewComposer;
use TypiCMS\Modules\Services\Facades\Services;
use TypiCMS\Modules\Services\Models\Service;

class ModuleServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/services.php', 'typicms.modules.services');
        $this->mergeConfigFrom(__DIR__ . '/../config/service_sections.php', 'typicms.modules.service_sections');
        $this->loadRoutesFrom(__DIR__ . '/../routes/services.php');

        $this->loadViewsFrom(resource_path('views'), 'services');

        AliasLoader::getInstance()->alias('Services', Services::class);

        // Observers
        Service::observe(new SlugObserver());

        View::composer('core::admin._sidebar', SidebarViewComposer::class);

        /*
         * Add the page in the view.
         */
        View::composer('services::public.*', function ($view) {
            $view->page = TypiCMS::getPageLinkedToModule('services');
        });
    }

    public function register(): void
    {
        $this->app->bind('Services', Service::class);
    }
}
