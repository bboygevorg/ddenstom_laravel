<?php

namespace TypiCMS\Modules\Equipments\Providers;

use Illuminate\Foundation\AliasLoader;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use TypiCMS\Modules\Core\Facades\TypiCMS;
use TypiCMS\Modules\Equipments\Composers\SidebarViewComposer;
use TypiCMS\Modules\Equipments\Facades\Equipments;
use TypiCMS\Modules\Equipments\Models\Equipment;

class ModuleServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/equipments.php', 'typicms.modules.equipments');

        $this->loadRoutesFrom(__DIR__ . '/../routes/equipments.php');

        $this->loadViewsFrom(resource_path('views'), 'equipments');

        AliasLoader::getInstance()->alias('Equipments', Equipments::class);

        View::composer('core::admin._sidebar', SidebarViewComposer::class);

        /*
         * Add the page in the view.
         */
        View::composer('equipments::public.*', function ($view) {
            $view->page = TypiCMS::getPageLinkedToModule('equipments');
        });
    }

    public function register(): void
    {
        $this->app->bind('Equipments', Equipment::class);
    }
}
