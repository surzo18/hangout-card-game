<?php


namespace App\Providers;

use App\Models\Newsletter\Newsletter;
use App\Models\Order\Order;
use App\Models\OrderHistory\OrderHistory;
use App\Models\Payment\Payment;
use App\Models\Product\Product;
use App\Models\Setting\Setting;
use App\Models\Shipping\Shipping;
use App\Models\TrackingVisit\TrackingVisit;
use App\Models\User\User;
use App\Repositories\Newsletter\INewsletterRepository;
use App\Repositories\Newsletter\NewsletterRepository;
use App\Repositories\Order\IOrderRepository;
use App\Repositories\Order\OrderRepository;
use App\Repositories\OrderHistory\IOrderHistoryRepository;
use App\Repositories\OrderHistory\OrderHistoryRepository;
use App\Repositories\Payment\IPaymentRepository;
use App\Repositories\Payment\PaymentRepository;
use App\Repositories\Product\IProductRepository;
use App\Repositories\Product\ProductRepository;
use App\Repositories\Settings\SettingRepository;
use App\Repositories\Settings\ISettingsRepository;
use App\Repositories\Shipping\IShippingRepository;
use App\Repositories\Shipping\ShippingRepository;
use App\Repositories\TrackingVisit\ITrackingVisitRepository;
use App\Repositories\TrackingVisit\TrackingVisitRepository;
use App\Repositories\User\IUserRepository;
use App\Repositories\User\UserRepository;
use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register all repository bindings.
     */
    public function register(): void
    {
        $this->app->bind(INewsletterRepository::class, fn() => new NewsletterRepository(new Newsletter()));
        $this->app->bind(IOrderRepository::class, fn() => new OrderRepository(new Order()));
        $this->app->bind(IOrderHistoryRepository::class, fn() => new OrderHistoryRepository(new OrderHistory()));
        $this->app->bind(IPaymentRepository::class, fn() => new PaymentRepository(new Payment()));
        $this->app->bind(IProductRepository::class, fn() => new ProductRepository(new Product()));
        $this->app->bind(ISettingsRepository::class, fn() => new SettingRepository(new Setting()));
        $this->app->bind(ITrackingVisitRepository::class, fn() => new TrackingVisitRepository(new TrackingVisit()));
        $this->app->bind(IUserRepository::class, fn() => new UserRepository(new User()));
        $this->app->bind(IShippingRepository::class, fn() => new ShippingRepository(new Shipping()));
    }
}
