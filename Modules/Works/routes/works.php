<?php

namespace TypiCMS\Modules\Works\Providers;

use Illuminate\Routing\Router;
use Illuminate\Support\Facades\Route;
use TypiCMS\Modules\Core\Facades\TypiCMS;
use TypiCMS\Modules\Works\Http\Controllers\AdminController;
use TypiCMS\Modules\Works\Http\Controllers\ApiController;
use TypiCMS\Modules\Works\Http\Controllers\PublicController;

/*
 * Front office routes
 */
if ($page = TypiCMS::getPageLinkedToModule('works')) {
    $middleware = $page->private ? ['public', 'auth'] : ['public'];
    foreach (locales() as $lang) {
        if ($page->isPublished($lang) && $uri = $page->uri($lang)) {
            Route::middleware($middleware)->prefix($uri)->name($lang . '::')->group(function (Router $router) {
                $router->get('/', [PublicController::class, 'index'])->name('index-works');
                $router->get('{slug}', [PublicController::class, 'show'])->name('work');
            });
        }
    }
}

/*
 * Admin routes
 */
Route::middleware('admin')->prefix('admin')->name('admin::')->group(function (Router $router) {
    $router->get('works', [AdminController::class, 'index'])->name('index-works')->middleware('can:read works');
    $router->get('works/export', [AdminController::class, 'export'])->name('export-works')->middleware('can:read works');
    $router->get('works/create', [AdminController::class, 'create'])->name('create-work')->middleware('can:create works');
    $router->get('works/{work}/edit', [AdminController::class, 'edit'])->name('edit-work')->middleware('can:read works');
    $router->post('works', [AdminController::class, 'store'])->name('store-work')->middleware('can:create works');
    $router->put('works/{work}', [AdminController::class, 'update'])->name('update-work')->middleware('can:update works');
});

/*
 * API routes
 */
Route::middleware(['api', 'auth:api'])->prefix('api')->group(function (Router $router) {
    $router->get('works', [ApiController::class, 'index'])->middleware('can:read works');
    $router->patch('works/{work}', [ApiController::class, 'updatePartial'])->middleware('can:update works');
    $router->delete('works/{work}', [ApiController::class, 'destroy'])->middleware('can:delete works');
});
