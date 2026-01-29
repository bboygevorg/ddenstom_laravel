<?php

namespace TypiCMS\Modules\Blogs\Providers;

use Illuminate\Routing\Router;
use Illuminate\Support\Facades\Route;
use TypiCMS\Modules\Core\Facades\TypiCMS;
use TypiCMS\Modules\Blogs\Http\Controllers\AdminController;
use TypiCMS\Modules\Blogs\Http\Controllers\ApiController;
use TypiCMS\Modules\Blogs\Http\Controllers\PublicController;

/*
 * Front office routes
 */
if ($page = TypiCMS::getPageLinkedToModule('blogs')) {
    $middleware = $page->private ? ['public', 'auth'] : ['public'];
    foreach (locales() as $lang) {
        if ($page->isPublished($lang) && $uri = $page->uri($lang)) {
            Route::middleware($middleware)->prefix($uri)->name($lang . '::')->group(function (Router $router) {
                $router->get('/', [PublicController::class, 'index'])->name('index-blogs');
            });
        }
    }
}

/*
 * Admin routes
 */
Route::middleware('admin')->prefix('admin')->name('admin::')->group(function (Router $router) {
    $router->get('blogs', [AdminController::class, 'index'])->name('index-blogs')->middleware('can:read blogs');
    $router->get('blogs/export', [AdminController::class, 'export'])->name('export-blogs')->middleware('can:read blogs');
    $router->get('blogs/create', [AdminController::class, 'create'])->name('create-blog')->middleware('can:create blogs');
    $router->get('blogs/{blog}/edit', [AdminController::class, 'edit'])->name('edit-blog')->middleware('can:read blogs');
    $router->post('blogs', [AdminController::class, 'store'])->name('store-blog')->middleware('can:create blogs');
    $router->put('blogs/{blog}', [AdminController::class, 'update'])->name('update-blog')->middleware('can:update blogs');
});

/*
 * API routes
 */
Route::middleware(['api', 'auth:api'])->prefix('api')->group(function (Router $router) {
    $router->get('blogs', [ApiController::class, 'index'])->middleware('can:read blogs');
    $router->patch('blogs/{blog}', [ApiController::class, 'updatePartial'])->middleware('can:update blogs');
    $router->delete('blogs/{blog}', [ApiController::class, 'destroy'])->middleware('can:delete blogs');
});
