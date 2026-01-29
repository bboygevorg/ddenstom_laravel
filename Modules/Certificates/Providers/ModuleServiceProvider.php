<?php

namespace TypiCMS\Modules\Certificates\Providers;

use Illuminate\Foundation\AliasLoader;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use TypiCMS\Modules\Core\Facades\TypiCMS;
use TypiCMS\Modules\Certificates\Composers\SidebarViewComposer;
use TypiCMS\Modules\Certificates\Facades\Certificates;
use TypiCMS\Modules\Certificates\Models\Certificate;

class ModuleServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/certificates.php', 'typicms.modules.certificates');

        $this->loadRoutesFrom(__DIR__ . '/../routes/certificates.php');

        $this->loadViewsFrom(resource_path('views'), 'certificates');

        AliasLoader::getInstance()->alias('Certificates', Certificates::class);


        View::composer('core::admin._sidebar', SidebarViewComposer::class);

        /*
         * Add the page in the view.
         */
        View::composer('certificates::public.*', function ($view) {
            $view->page = TypiCMS::getPageLinkedToModule('certificates');
        });
    }

    public function register(): void
    {
        $this->app->bind('Certificates', Certificate::class);
    }
}
