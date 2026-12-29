<?php

namespace App\Providers;

use App\Services\Auth\AuthService;
use App\Services\Auth\IAuthService;
use App\Services\DeviceDetectorService\DeviceDetectorService;
use App\Services\DeviceDetectorService\IDeviceDetectorService;
use App\Services\Email\EmailService;
use App\Services\Email\IEmailService;
use App\Services\Language\ILanguageService;
use App\Services\Language\LanguageService;
use App\Services\Log\ILogService;
use App\Services\Log\LogService;
use App\Services\Newsletter\INewsletterService;
use App\Services\Newsletter\NewsletterService;
use App\Services\Order\IOrderService;
use App\Services\Order\OrderService;
use App\Services\Product\IProductService;
use App\Services\Product\ProductService;
use App\Services\Settings\ISettingsService;
use App\Services\Settings\SettingsService;

use App\Services\Shipping\IShippingService;
use App\Services\Shipping\ShippingService;
use App\Services\Stripe\IStripeService;
use App\Services\Stripe\StripeService;
use App\Services\Theme\IThemeService;
use App\Services\Theme\ThemeService;
use App\Services\TrackingVisitService\ITrackingVisitService;
use App\Services\TrackingVisitService\TrackingVisitService;
use Illuminate\Support\ServiceProvider;
use App\Services\Homepage\HomepageService;
use App\Services\Homepage\IHomepageService;

/**
 * Class ServiceServiceProvider
 *
 * Registers application service bindings for the service layer.
 * This separates application logic (services) from infrastructure concerns (repositories).
 *
 * @package App\Providers
 */
class ServiceServiceProvider extends ServiceProvider
{
    /**
     * Register bindings for service-layer interfaces and implementations.
     *
     * @return void
     */
    public function register(): void
    {
        $this->app->bind(IAuthService::class, AuthService::class);
        $this->app->bind(IHomepageService::class, HomepageService::class);
        $this->app->bind(ILanguageService::class, LanguageService::class);
        $this->app->bind(ISettingsService::class, SettingsService::class);
        $this->app->bind(IProductService::class, ProductService::class);
        $this->app->bind(INewsletterService::class, NewsletterService::class);
        $this->app->bind(ITrackingVisitService::class, TrackingVisitService::class);
        $this->app->bind(IThemeService::class, ThemeService::class);
        $this->app->bind(IEmailService::class, EmailService::class);
        $this->app->bind(IShippingService::class, ShippingService::class);
        $this->app->bind(IOrderService::class, OrderService::class);
        $this->app->bind(IStripeService::class, StripeService::class);
        $this->app->bind(IDeviceDetectorService::class, DeviceDetectorService::class);
        $this->app->bind(ILogService::class, LogService::class);
    }
}
