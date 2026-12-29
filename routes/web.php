<?php

use App\Http\Controllers\Home\HomeController;
use App\Http\Controllers\Language\LanguageController;
use App\Http\Controllers\Newsletter\NewsletterController;
use App\Http\Controllers\Order\OrderController;
use App\Http\Controllers\Rulebook\RulebookController;
use App\Http\Middleware\RestrictToTestEnvironment;
use App\Support\Constants\RouteNames\RouteNamesCheckout;
use App\Support\Constants\RouteNames\RouteNamesPublic;
use App\Support\Constants\ViewNames\ViewNamesPublic;
use Illuminate\Support\Facades\Route;

// Include admin routes
require base_path('routes/admin.php');

Route::middleware([RestrictToTestEnvironment::class])->group(function () {

    Route::get('/', [HomeController::class, 'index'])->name(RouteNamesPublic::HOME);
    Route::view('/cookie-policy', ViewNamesPublic::COOKIE_POLICY)->name(RouteNamesPublic::COOKIE_POLICY);
    Route::view('/terms', ViewNamesPublic::TERMS)->name(RouteNamesPublic::TERMS);
    Route::get('/rules', [RulebookController::class, 'show'])->name(RouteNamesPublic::RULES);

    Route::get('/lang/{lang}', [LanguageController::class, 'switchLang'])->name(RouteNamesPublic::LANG_SWITCH);

    Route::post('/subscribe', [NewsletterController::class, 'subscribe'])->name(RouteNamesPublic::NEWSLETTER_SUBSCRIBE);

    Route::get('/order/email', [OrderController::class, 'showEmailStep'])->name(RouteNamesCheckout::EMAIL_STEP);
    Route::post('/order/email', [OrderController::class, 'handleEmailSubmission'])->name(RouteNamesCheckout::EMAIL_SUBMIT);

    Route::get('/order/{order_id}', [OrderController::class, 'showPersonalDetailsStep'])->name(RouteNamesCheckout::PERSONAL_DETAILS_STEP  );
    Route::post('/order/{order_id}', [OrderController::class, 'handlePersonalDetailsSubmission'])->name(RouteNamesCheckout::PERSONAL_DETAILS_SUBMIT);

    Route::get('/order/payment/{order_id}', [OrderController::class, 'initiatePayment'])->name(RouteNamesCheckout::PAYMENT);
    Route::get('/order/success/{order_id}', [OrderController::class, 'showOrderSuccess'])->name(RouteNamesCheckout::SUCCESS);
    Route::get('/order/error/{order_id}', [OrderController::class, 'showOrderFailure'])->name(RouteNamesCheckout::FAILURE);
});

