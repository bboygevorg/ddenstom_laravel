<?php

namespace TypiCMS\Modules\Services\Providers;

use Illuminate\Routing\Router;
use Illuminate\Support\Facades\Route;
use TypiCMS\Modules\Core\Facades\TypiCMS;
use TypiCMS\Modules\Services\Http\Controllers\AdminController;
use TypiCMS\Modules\Services\Http\Controllers\ServiceSectionsAdminController;
use TypiCMS\Modules\Services\Http\Controllers\ApiController;
use TypiCMS\Modules\Services\Http\Controllers\ServiceSectionsApiController;
use TypiCMS\Modules\Services\Http\Controllers\PublicController;

/*
 * Front office routes
 */
if ($page = TypiCMS::getPageLinkedToModule('services')) {
    $middleware = $page->private ? ['public', 'auth'] : ['public'];
    foreach (locales() as $lang) {
        if ($page->isPublished($lang) && $uri = $page->uri($lang)) {
            Route::middleware($middleware)->prefix($uri)->name($lang . '::')->group(function (Router $router) {
                $router->get('/', [PublicController::class, 'index'])->name('index-services');
                $router->get('{slug}', [PublicController::class, 'show'])->name('service');
                $router->get('{slug}/{section}', [PublicController::class, 'showSection'])->name('service-section');
            });
        }
    }
}

/*
 * Admin routes
 */
Route::middleware('admin')->prefix('admin')->name('admin::')->group(function (Router $router) {
    $router->get('services', [AdminController::class, 'index'])->name('index-services')->middleware('can:read services');
    $router->get('services/export', [AdminController::class, 'export'])->name('export-services')->middleware('can:read services');
    $router->get('services/create', [AdminController::class, 'create'])->name('create-service')->middleware('can:create services');
    $router->get('services/{service}/edit', [AdminController::class, 'edit'])->name('edit-service')->middleware('can:read services');
    $router->post('services', [AdminController::class, 'store'])->name('store-service')->middleware('can:create services');
    $router->put('services/{service}', [AdminController::class, 'update'])->name('update-service')->middleware('can:update services');

    $router->get('services/{service}/sections/create', [ServiceSectionsAdminController::class, 'create'])->name('create-service_section')->middleware('can:create service_sections');
    $router->get('services/{service}/sections/{section}/edit', [ServiceSectionsAdminController::class, 'edit'])->name('edit-service_section')->middleware('can:read service_sections');
    $router->post('services/{service}/sections', [ServiceSectionsAdminController::class, 'store'])->name('store-service_section')->middleware('can:create service_sections');
    $router->put('services/{service}/sections/{section}', [ServiceSectionsAdminController::class, 'update'])->name('update-service_section')->middleware('can:update service_sections');
    $router->post('services/{service}/sections/sort', [ServiceSectionsAdminController::class, 'sort'])->name('sort-service_sections');

    $router->get('sections', [ServiceSectionsAdminController::class, 'index'])->name('index-service_sections')->middleware('can:read service_sections');
    $router->delete('sections/{section}', [ServiceSectionsAdminController::class, 'destroyMultiple'])->name('destroy-service_section')->middleware('can:delete service_sections');
});

/*
 * API routes
 */
Route::middleware(['api', 'auth:api'])->prefix('api')->group(function (Router $router) {
    $router->get('services', [ApiController::class, 'index'])->middleware('can:read services');
    $router->patch('services/{service}', [ApiController::class, 'updatePartial'])->middleware('can:update services');
    $router->delete('services/{service}', [ApiController::class, 'destroy'])->middleware('can:delete services');

    $router->get('services/{service}/sections', [ServiceSectionsApiController::class, 'index'])->middleware('can:read service_sections');
    $router->patch('services/{service}/sections/{section}', [ServiceSectionsApiController::class, 'updatePartial'])->middleware('can:update service_sections');
    $router->delete('services/{service}/sections/{section}', [ServiceSectionsApiController::class, 'destroy'])->middleware('can:delete service_sections');
});
