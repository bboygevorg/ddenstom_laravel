<?php

namespace TypiCMS\Modules\Promotions\Providers;

use Illuminate\Foundation\AliasLoader;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use TypiCMS\Modules\Core\Facades\TypiCMS;
use TypiCMS\Modules\Core\Observers\SlugObserver;
use TypiCMS\Modules\Promotions\Composers\SidebarViewComposer;
use TypiCMS\Modules\Promotions\Facades\Promotions;
use TypiCMS\Modules\Promotions\Models\Promotion;

class ModuleServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/promotions.php', 'typicms.modules.promotions');

        $this->loadRoutesFrom(__DIR__ . '/../routes/promotions.php');

        $this->loadViewsFrom(resource_path('views'), 'promotions');

        AliasLoader::getInstance()->alias('Promotions', Promotions::class);

        // Observers
        Promotion::observe(new SlugObserver());

        View::composer('core::admin._sidebar', SidebarViewComposer::class);

        /*
         * Add the page in the view.
         */
        View::composer('promotions::public.*', function ($view) {
            $view->page = TypiCMS::getPageLinkedToModule('promotions');
        });
    }

    public function register(): void
    {
        $this->app->bind('Promotions', Promotion::class);
    }
}
