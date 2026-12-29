<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminLogsController;
use App\Http\Controllers\Admin\AdminNewsletterController;
use App\Http\Controllers\Admin\AdminOrderController;
use App\Http\Controllers\Admin\AdminProductController;
use App\Http\Controllers\Admin\AdminSettingsController;
use App\Http\Controllers\Admin\AdminShippingController;
use App\Http\Controllers\Auth\AuthController;
use App\Support\Constants\RouteNames\Admin\RouteNamesAdmin;
use Illuminate\Support\Facades\Route;

Route::get('/admin/login', [AuthController::class, 'showLoginForm'])->name(RouteNamesAdmin::LOGIN);
Route::post('/admin/login', [AuthController::class, 'login'])->name(RouteNamesAdmin::LOGIN_POST);

Route::prefix('admin')->middleware(['admin'])->group(function () {
    Route::get('/', [AdminDashboardController::class, 'show'])->name(RouteNamesAdmin::DASHBOARD);
    Route::post('/admin/logout', [AuthController::class, 'logout'])->name(RouteNamesAdmin::LOGOUT);

    // Orders
    Route::get('/orders', [AdminOrderController::class, 'index'])->name(RouteNamesAdmin::ORDERS);
    Route::get('/orders/{order}', [AdminOrderController::class, 'show'])->name(RouteNamesAdmin::ORDERS_SHOW);
    Route::patch('/orders/{order}/status/{order_status}', [AdminOrderController::class, 'updateStatus'])->name(RouteNamesAdmin::ORDERS_UPDATE_STATUS);
    Route::get('/orders/{order_id}/invoice', [AdminOrderController::class, 'generateInvoice'])->name(RouteNamesAdmin::ORDERS_INVOICE);

    // Products
    Route::get('/products', [AdminProductController::class, 'index'])->name(RouteNamesAdmin::PRODUCTS);
    Route::get('/products/create', [AdminProductController::class, 'create'])->name(RouteNamesAdmin::PRODUCTS_CREATE);
    Route::post('/products', [AdminProductController::class, 'store'])->name(RouteNamesAdmin::PRODUCTS_STORE);
    Route::get('/products/{id}', [AdminProductController::class, 'show'])->name(RouteNamesAdmin::PRODUCTS_SHOW);
    Route::patch('/products/{id}', [AdminProductController::class, 'update'])->name(RouteNamesAdmin::PRODUCTS_UPDATE);
    Route::delete('/products/{id}', [AdminProductController::class, 'destroy'])->name(RouteNamesAdmin::PRODUCTS_DELETE);
    Route::get('/products/{id}/edit', [AdminProductController::class, 'edit'])->name(RouteNamesAdmin::PRODUCTS_EDIT);

    // Newsletters
    Route::get('/newsletters', [AdminNewsletterController::class, 'index'])->name(RouteNamesAdmin::NEWSLETTERS);
    Route::patch('/newsletters/{id}/toggle', [AdminNewsletterController::class, 'toggleStatus'])->name(RouteNamesAdmin::NEWSLETTERS_TOGGLE);
    Route::delete('/newsletters/{id}', [AdminNewsletterController::class, 'destroy'])->name(RouteNamesAdmin::NEWSLETTERS_DESTROY);
    Route::get('/newsletters/send', [AdminNewsletterController::class, 'showSendNewsletterForm'])->name(RouteNamesAdmin::NEWSLETTERS_SEND);
    Route::post('/newsletters/send', [AdminNewsletterController::class, 'sendNewsletter'])->name(RouteNamesAdmin::NEWSLETTERS_SEND_POST);

    // Settings
    Route::get('/settings', [AdminSettingsController::class, 'index'])->name(RouteNamesAdmin::SETTINGS);
    Route::post('/settings', [AdminSettingsController::class, 'update'])->name(RouteNamesAdmin::SETTINGS_UPDATE);

    // Logs
    Route::get('/logs', [AdminLogsController::class, 'index'])->name(RouteNamesAdmin::LOGS);
    Route::post('/logs/clear', [AdminLogsController::class, 'clear'])->name(RouteNamesAdmin::LOGS_CLEAR);

    // Shippings
    Route::get('/shippings', [AdminShippingController::class, 'index'])->name(RouteNamesAdmin::SHIPPINGS);
    Route::get('/shippings/{id}/edit', [AdminShippingController::class, 'edit'])->name(RouteNamesAdmin::SHIPPINGS_UPDATE);
    Route::patch('/shippings/{id}', [AdminShippingController::class, 'update'])->name(RouteNamesAdmin::SHIPPINGS_UPDATE_PATCH);
});
