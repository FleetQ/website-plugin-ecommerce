<?php

use FleetQ\EcommercePlugin\Http\Controllers\PublicCheckoutController;
use FleetQ\EcommercePlugin\Http\Controllers\PublicProductController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| FleetQ E-commerce Public Routes
|--------------------------------------------------------------------------
|
| These routes are unauthenticated — they serve the static site's JavaScript
| requests for product data and checkout session creation.
|
| Rate limiting is applied to prevent abuse.
|
*/

Route::prefix('api/public/sites/{slug}')
    ->middleware(['throttle:60,1'])
    ->group(function () {
        Route::get('products', [PublicProductController::class, 'index'])
            ->name('fleetq.ecommerce.products.index');

        Route::get('products/{productSlug}', [PublicProductController::class, 'show'])
            ->name('fleetq.ecommerce.products.show');

        Route::post('checkout', PublicCheckoutController::class)
            ->middleware(['throttle:20,1'])
            ->name('fleetq.ecommerce.checkout');
    });
