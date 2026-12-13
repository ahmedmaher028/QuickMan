<?php

use App\Http\Controllers\Api\V1\CatalogApiController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->name('api.v1.')->group(function (): void {
    Route::get('/health', [CatalogApiController::class, 'health'])->name('health');
    Route::get('/categories', [CatalogApiController::class, 'categories'])->name('categories.index');
    Route::get('/products', [CatalogApiController::class, 'products'])->name('products.index');
    Route::get('/products/{product}', [CatalogApiController::class, 'product'])->name('products.show');
    Route::get('/zones', [CatalogApiController::class, 'zones'])->name('zones.index');
});
