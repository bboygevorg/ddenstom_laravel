<?php

namespace TypiCMS\Modules\Blogs\Providers;

use Illuminate\Foundation\AliasLoader;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use TypiCMS\Modules\Core\Facades\TypiCMS;
use TypiCMS\Modules\Blogs\Composers\SidebarViewComposer;
use TypiCMS\Modules\Blogs\Facades\Blogs;
use TypiCMS\Modules\Blogs\Models\Blog;

class ModuleServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/blogs.php', 'typicms.modules.blogs');

        $this->loadRoutesFrom(__DIR__ . '/../routes/blogs.php');

        $this->loadViewsFrom(resource_path('views'), 'blogs');

        AliasLoader::getInstance()->alias('Blogs', Blogs::class);

        View::composer('core::admin._sidebar', SidebarViewComposer::class);

        /*
         * Add the page in the view.
         */
        View::composer('blogs::public.*', function ($view) {
            $view->page = TypiCMS::getPageLinkedToModule('blogs');
        });
    }

    public function register(): void
    {
        $this->app->bind('Blogs', Blog::class);
    }
}
