<?php

namespace TypiCMS\Modules\Certificates\Providers;

use Illuminate\Routing\Router;
use Illuminate\Support\Facades\Route;
use TypiCMS\Modules\Core\Facades\TypiCMS;
use TypiCMS\Modules\Certificates\Http\Controllers\AdminController;
use TypiCMS\Modules\Certificates\Http\Controllers\ApiController;
use TypiCMS\Modules\Certificates\Http\Controllers\PublicController;

/*
 * Admin routes
 */
Route::middleware('admin')->prefix('admin')->name('admin::')->group(function (Router $router) {
    $router->get('certificates/{doctor}/create', [AdminController::class, 'create'])->name('create-certificate')->middleware('can:create certificates');
    $router->get('certificates/{doctor}/{certificate}/edit', [AdminController::class, 'edit'])->name('edit-certificate')->middleware('can:read certificates');
    $router->post('certificates/{doctor}', [AdminController::class, 'store'])->name('store-certificate')->middleware('can:create certificates');
    $router->put('certificates/{doctor}/{certificate}', [AdminController::class, 'update'])->name('update-certificate')->middleware('can:update certificates');
});

/*
 * API routes
 */
Route::middleware(['api', 'auth:api'])->prefix('api')->group(function (Router $router) {
    $router->get('certificates/{doctor}', [ApiController::class, 'index'])->middleware('can:read certificates');
    $router->patch('certificates/{doctor}/{certificate}', [ApiController::class, 'updatePartial'])->middleware('can:update certificates');
    $router->delete('certificates/{doctor}/{certificate}', [ApiController::class, 'destroy'])->middleware('can:delete certificates');
});
