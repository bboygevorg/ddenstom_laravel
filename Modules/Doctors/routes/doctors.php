<?php

namespace TypiCMS\Modules\Doctors\Providers;

use Illuminate\Routing\Router;
use Illuminate\Support\Facades\Route;
use TypiCMS\Modules\Core\Facades\TypiCMS;
use TypiCMS\Modules\Doctors\Http\Controllers\AdminController;
use TypiCMS\Modules\Doctors\Http\Controllers\ApiController;
use TypiCMS\Modules\Doctors\Http\Controllers\PublicController;

/*
 * Front office routes
 */
if ($page = TypiCMS::getPageLinkedToModule('doctors')) {
    $middleware = $page->private ? ['public', 'auth'] : ['public'];
    foreach (locales() as $lang) {
        if ($page->isPublished($lang) && $uri = $page->uri($lang)) {
            Route::middleware($middleware)->prefix($uri)->name($lang . '::')->group(function (Router $router) {
                $router->get('/', [PublicController::class, 'index'])->name('index-doctors');
                $router->get('{slug}', [PublicController::class, 'show'])->name('doctor');
            });
        }
    }
}

/*
 * Admin routes
 */
Route::middleware('admin')->prefix('admin')->name('admin::')->group(function (Router $router) {
    $router->get('doctors', [AdminController::class, 'index'])->name('index-doctors')->middleware('can:read doctors');
    $router->get('doctors/export', [AdminController::class, 'export'])->name('export-doctors')->middleware('can:read doctors');
    $router->get('doctors/create', [AdminController::class, 'create'])->name('create-doctor')->middleware('can:create doctors');
    $router->get('doctors/{doctor}/edit', [AdminController::class, 'edit'])->name('edit-doctor')->middleware('can:read doctors');
    $router->post('doctors', [AdminController::class, 'store'])->name('store-doctor')->middleware('can:create doctors');
    $router->put('doctors/{doctor}', [AdminController::class, 'update'])->name('update-doctor')->middleware('can:update doctors');
});

/*
 * API routes
 */
Route::middleware(['api', 'auth:api'])->prefix('api')->group(function (Router $router) {
    $router->get('doctors', [ApiController::class, 'index'])->middleware('can:read doctors');
    $router->patch('doctors/{doctor}', [ApiController::class, 'updatePartial'])->middleware('can:update doctors');
    $router->delete('doctors/{doctor}', [ApiController::class, 'destroy'])->middleware('can:delete doctors');
});
