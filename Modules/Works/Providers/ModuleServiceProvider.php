<?php

namespace TypiCMS\Modules\Works\Providers;

use Illuminate\Foundation\AliasLoader;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use TypiCMS\Modules\Core\Facades\TypiCMS;
use TypiCMS\Modules\Core\Observers\SlugObserver;
use TypiCMS\Modules\Works\Composers\SidebarViewComposer;
use TypiCMS\Modules\Works\Facades\Works;
use TypiCMS\Modules\Works\Models\Work;

class ModuleServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/works.php', 'typicms.modules.works');

        $this->loadRoutesFrom(__DIR__ . '/../routes/works.php');

        $this->loadViewsFrom(resource_path('views'), 'works');

        AliasLoader::getInstance()->alias('Works', Works::class);

        // Observers
        Work::observe(new SlugObserver());

        View::composer('core::admin._sidebar', SidebarViewComposer::class);

        /*
         * Add the page in the view.
         */
        View::composer('works::public.*', function ($view) {
            $view->page = TypiCMS::getPageLinkedToModule('works');
        });
    }

    public function register(): void
    {
        $this->app->bind('Works', Work::class);
    }
}
