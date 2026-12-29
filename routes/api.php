<?php

use App\Http\Controllers\Api\StripeWebhookController;
use App\Support\Constants\ViewNames\Api\ViewNamesApi;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::post('/webhooks/stripe', [StripeWebhookController::class, 'handle'])->name(ViewNamesApi::ROUTE_STRIPE);
