<?php

namespace TypiCMS\Modules\Equipments\Providers;

use Illuminate\Routing\Router;
use Illuminate\Support\Facades\Route;
use TypiCMS\Modules\Core\Facades\TypiCMS;
use TypiCMS\Modules\Equipments\Http\Controllers\AdminController;
use TypiCMS\Modules\Equipments\Http\Controllers\ApiController;
use TypiCMS\Modules\Equipments\Http\Controllers\PublicController;

/*
 * Front office routes
 */
if ($page = TypiCMS::getPageLinkedToModule('equipments')) {
    $middleware = $page->private ? ['public', 'auth'] : ['public'];
    foreach (locales() as $lang) {
        if ($page->isPublished($lang) && $uri = $page->uri($lang)) {
            Route::middleware($middleware)->prefix($uri)->name($lang . '::')->group(function (Router $router) {
                $router->get('/', [PublicController::class, 'index'])->name('index-equipments');
            });
        }
    }
}

/*
 * Admin routes
 */
Route::middleware('admin')->prefix('admin')->name('admin::')->group(function (Router $router) {
    $router->get('equipments', [AdminController::class, 'index'])->name('index-equipments')->middleware('can:read equipments');
    $router->get('equipments/export', [AdminController::class, 'export'])->name('export-equipments')->middleware('can:read equipments');
    $router->get('equipments/create', [AdminController::class, 'create'])->name('create-equipment')->middleware('can:create equipments');
    $router->get('equipments/{equipment}/edit', [AdminController::class, 'edit'])->name('edit-equipment')->middleware('can:read equipments');
    $router->post('equipments', [AdminController::class, 'store'])->name('store-equipment')->middleware('can:create equipments');
    $router->put('equipments/{equipment}', [AdminController::class, 'update'])->name('update-equipment')->middleware('can:update equipments');
});

/*
 * API routes
 */
Route::middleware(['api', 'auth:api'])->prefix('api')->group(function (Router $router) {
    $router->get('equipments', [ApiController::class, 'index'])->middleware('can:read equipments');
    $router->patch('equipments/{equipment}', [ApiController::class, 'updatePartial'])->middleware('can:update equipments');
    $router->delete('equipments/{equipment}', [ApiController::class, 'destroy'])->middleware('can:delete equipments');
});
