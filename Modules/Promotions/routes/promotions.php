<?php

namespace TypiCMS\Modules\Promotions\Providers;

use Illuminate\Routing\Router;
use Illuminate\Support\Facades\Route;
use TypiCMS\Modules\Core\Facades\TypiCMS;
use TypiCMS\Modules\Promotions\Http\Controllers\AdminController;
use TypiCMS\Modules\Promotions\Http\Controllers\ApiController;
use TypiCMS\Modules\Promotions\Http\Controllers\PublicController;

/*
 * Front office routes
 */
if ($page = TypiCMS::getPageLinkedToModule('promotions')) {
    $middleware = $page->private ? ['public', 'auth'] : ['public'];
    foreach (locales() as $lang) {
        if ($page->isPublished($lang) && $uri = $page->uri($lang)) {
            Route::middleware($middleware)->prefix($uri)->name($lang . '::')->group(function (Router $router) {
                $router->get('/', [PublicController::class, 'index'])->name('index-promotions');
                $router->get('{slug}', [PublicController::class, 'show'])->name('promotion');
            });
        }
    }
}

/*
 * Admin routes
 */
Route::middleware('admin')->prefix('admin')->name('admin::')->group(function (Router $router) {
    $router->get('promotions', [AdminController::class, 'index'])->name('index-promotions')->middleware('can:read promotions');
    $router->get('promotions/export', [AdminController::class, 'export'])->name('export-promotions')->middleware('can:read promotions');
    $router->get('promotions/create', [AdminController::class, 'create'])->name('create-promotion')->middleware('can:create promotions');
    $router->get('promotions/{promotion}/edit', [AdminController::class, 'edit'])->name('edit-promotion')->middleware('can:read promotions');
    $router->post('promotions', [AdminController::class, 'store'])->name('store-promotion')->middleware('can:create promotions');
    $router->put('promotions/{promotion}', [AdminController::class, 'update'])->name('update-promotion')->middleware('can:update promotions');
});

/*
 * API routes
 */
Route::middleware(['api', 'auth:api'])->prefix('api')->group(function (Router $router) {
    $router->get('promotions', [ApiController::class, 'index'])->middleware('can:read promotions');
    $router->patch('promotions/{promotion}', [ApiController::class, 'updatePartial'])->middleware('can:update promotions');
    $router->delete('promotions/{promotion}', [ApiController::class, 'destroy'])->middleware('can:delete promotions');
});
