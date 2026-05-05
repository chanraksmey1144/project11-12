<?php

use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\MenuItemController as AdminMenuItemController;
use App\Http\Controllers\Admin\OrderManagementController;
use App\Http\Controllers\Admin\ReservationManagementController;
use App\Http\Controllers\Admin\TableController as AdminTableController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CatalogController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\PublicSettingsController;
use App\Http\Controllers\Api\ReservationController;
use App\Http\Controllers\Api\SettingsController;
use App\Http\Controllers\Api\StatisticsController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::post('/auth/register', [AuthController::class, 'register']);
    Route::post('/auth/login', [AuthController::class, 'login']);

    Route::get('/categories', [CatalogController::class, 'categories']);
    Route::get('/menu-items', [CatalogController::class, 'menuItems']);
    Route::get('/menu-items/{menuItem:slug}', [CatalogController::class, 'showMenuItem']);
    Route::get('/tables', [CatalogController::class, 'tables']);

    Route::post('/reservations', [ReservationController::class, 'store']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/user', [AuthController::class, 'profile']);
        Route::post('/auth/logout', [AuthController::class, 'logout']);

        Route::get('/orders', [OrderController::class, 'index']);
        Route::post('/orders', [OrderController::class, 'store']);
        Route::get('/orders/{order}', [OrderController::class, 'show']);

        Route::get('/reservations', [ReservationController::class, 'index']);
        Route::get('/reservations/{reservation}', [ReservationController::class, 'show']);

        // Settings API
        Route::get('/settings', [SettingsController::class, 'index']);
        Route::put('/settings', [SettingsController::class, 'update']);

        // Statistics API (Admin)
        Route::prefix('statistics')->group(function () {
            Route::get('/dashboard', [StatisticsController::class, 'dashboard']);
            Route::get('/hourly', [StatisticsController::class, 'hourly']);
            Route::get('/revenue', [StatisticsController::class, 'revenue']);
            Route::get('/order-types', [StatisticsController::class, 'orderTypes']);
            Route::get('/payment-methods', [StatisticsController::class, 'paymentMethods']);
            Route::get('/best-sellers', [StatisticsController::class, 'bestSellers']);
            Route::get('/performance', [StatisticsController::class, 'performance']);
            Route::get('/kitchen', [StatisticsController::class, 'kitchenStats']);
        });

        // Admin Routes - Categories
        Route::middleware('role:admin')->prefix('admin')->group(function () {
            Route::apiResource('/categories', AdminCategoryController::class);
            Route::apiResource('/menu-items', AdminMenuItemController::class)->scoped(['menu_item' => 'id']);
            Route::post('/menu-items/{menuItem:id}/toggle-availability', [AdminMenuItemController::class, 'toggleAvailability']);
            Route::post('/menu-items/{menuItem:id}/toggle-featured', [AdminMenuItemController::class, 'toggleFeatured']);

            // Tables Management
            Route::apiResource('/tables', AdminTableController::class);
            Route::post('/tables/{table}/status', [AdminTableController::class, 'updateStatus']);

            // Orders Management
            Route::get('/orders/export/csv', [OrderManagementController::class, 'export']);
            Route::get('/orders/stats', [OrderManagementController::class, 'stats']);
            Route::patch('/orders/{order}/status', [OrderManagementController::class, 'updateStatus']);
            Route::patch('/orders/{order}/payment', [OrderManagementController::class, 'updatePayment']);
            Route::apiResource('/orders', OrderManagementController::class)->only(['index', 'show', 'update']);

            // Reservations Management
            Route::get('/reservations/stats', [ReservationManagementController::class, 'getStats']);
            Route::patch('/reservations/{reservation}/status', [ReservationManagementController::class, 'updateStatus']);
            Route::apiResource('/reservations', ReservationManagementController::class)->only(['index', 'show']);
        });
    });

    // Public read-only settings (no auth)
    Route::get('/public-settings', [PublicSettingsController::class, 'index']);
});
