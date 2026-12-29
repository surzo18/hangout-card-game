<?php

namespace Controller;

use App\Models\OrderProduct\OrderProduct;
use App\Models\Product\Product;
use App\Models\Shipping\Shipping;
use App\Models\User\User;
use App\Repositories\Order\IOrderRepository;
use App\Repositories\Product\IProductRepository;
use App\Repositories\Shipping\IShippingRepository;
use App\Services\Order\IOrderService;
use App\Services\Stripe\IStripeService;
use App\Support\Constants\RouteNames\RouteNamesCheckout;
use App\Support\Constants\ViewNames\Admin\ViewNamesAdmin;
use App\Support\Constants\ViewNames\ViewNamesCheckout;
use App\Support\Enums\OrderStatus;
use App\Support\Enums\ShippingMethod;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery;
use Tests\TestCase;
use App\Models\Order\Order;

/**
 * Class OrderControllerTest
 *
 * Feature tests for the order checkout process.
 */
class OrderControllerTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_displays_the_email_input_step(): void
    {
        $response = $this->get(route(RouteNamesCheckout::EMAIL_STEP));

        $response->assertStatus(200);
        $response->assertViewIs(ViewNamesAdmin::PAYMENT_STEP_EMAIL);
    }

    /** @test */
    public function it_creates_order_and_redirects_to_personal_step(): void
    {
        $response = $this->post(route(RouteNamesCheckout::EMAIL_SUBMIT), [
            User::EMAIL => 'test@example.com',
        ]);

        $order = Order::latest()->first();

        $response->assertRedirectToRoute(RouteNamesCheckout::PERSONAL_DETAILS_STEP, [
            'order_id' => $order->id,
        ]);

        $this->assertDatabaseHas(Order::TABLE, [
            Order::EMAIL => 'test@example.com',
            Order::ID => $order->id,
        ]);
    }

    /** @test */
    public function it_fails_validation_with_invalid_email(): void
    {
        $response = $this->from(route(RouteNamesCheckout::EMAIL_STEP))
            ->post(route(RouteNamesCheckout::EMAIL_SUBMIT), [
            ]);

        $response->assertRedirect(route(RouteNamesCheckout::EMAIL_STEP));
        $response->assertSessionHasErrors(User::EMAIL);
        $this->assertDatabaseCount(Order::TABLE, 0);

        $response = $this->from(route(RouteNamesCheckout::EMAIL_STEP))
            ->post(route(RouteNamesCheckout::EMAIL_SUBMIT), [
                User::EMAIL => 'invalid-email',
            ]);

        $response->assertRedirect(route(RouteNamesCheckout::EMAIL_STEP));
        $response->assertSessionHasErrors(User::EMAIL);
        $this->assertDatabaseCount(Order::TABLE, 0);
    }

    /** @test */
    public function it_displays_personal_details_step_when_email_is_present(): void
    {
        $order = Order::factory()->create([
            Order::EMAIL => 'test@example.com',
        ]);

        $product = Product::factory()->create(['sku' => 'HNG-MAIN']);
        $shipping = collect([
            Shipping::factory()->specific(ShippingMethod::PACKETA_HOME_DELIVERY),
            Shipping::factory()->specific(ShippingMethod::PACKETA_CASH_ON_DELIVERY),
        ]);

        $orderRepo = Mockery::mock(IOrderRepository::class);
        $orderRepo->shouldReceive('findByIdWithProducts')
            ->once()
            ->with($order->id)
            ->andReturn($order);
        $this->app->instance(IOrderRepository::class, $orderRepo);

        $productRepo = Mockery::mock(IProductRepository::class);
        $productRepo->shouldReceive('findBySKU')
            ->once()
            ->with('HNG-MAIN')
            ->andReturn($product);
        $this->app->instance(IProductRepository::class, $productRepo);

        $shippingRepo = Mockery::mock(IShippingRepository::class);
        $shippingRepo->shouldReceive('all')
            ->once()
            ->andReturn($shipping);
        $this->app->instance(IShippingRepository::class, $shippingRepo);

        $response = $this->get(route(RouteNamesCheckout::PERSONAL_DETAILS_STEP, ['order_id' => $order->id]));

        $response->assertStatus(200);
        $response->assertViewIs(ViewNamesCheckout::STEP_PERSONAL_INFO);
        $response->assertSee('<h4 class="text-white mb-3">', false);
    }

    /** @test */
    public function it_fills_order_details_and_redirects_to_payment(): void
    {
        $order = Order::factory()->create();
        Shipping::factory()->create([
            Shipping::NAME => ShippingMethod::PACKETA_HOME_DELIVERY->value,
        ]);

        $product = Product::factory()->create();

        $payload = [
            Order::ID => $order->id,
            Order::EMAIL => $order->email,
            Order::FIRSTNAME => $order->firstname,
            Order::SURNAME => $order->surname,
            Order::PHONE => $order->phone,
            Order::STREET => $order->street,
            Order::HOUSE_NUMBER => $order->house_number,
            Order::CITY => $order->city,
            Order::POSTAL_CODE => $order->postal_code,
            Order::COUNTRY => $order->country,
            Order::PAYMENT_METHOD => \App\Support\Enums\PaymentMethod::CARD->value,
            Order::AGREE_TERMS => true,
            Order::CONFIRM_AGE => true,
            Order::SUBSCRIBE_NEWSLETTER => true,
            Order::SHIPPING_TYPE => ShippingMethod::PACKETA_HOME_DELIVERY->value,
            Order::ZBOX_ID => null,
            Order::ZBOX_NAME => null,
            Product::TABLE => [
                [
                    Product::ID => $product->id,
                    OrderProduct::QUANTITY => 2,
                ],
            ],
        ];

        $service = Mockery::mock(IOrderService::class);
        $service->shouldReceive('fillOrderDetails')
            ->once()
            ->andReturnTrue();

        $this->app->instance(IOrderService::class, $service);

        $response = $this->post(
            route(RouteNamesCheckout::PERSONAL_DETAILS_SUBMIT, ['order_id' => $order->id]),
            $payload
        );

        $response->assertRedirect(route(RouteNamesCheckout::PAYMENT, ['order_id' => $order->id]));
    }

    /** @test */
    public function it_fills_order_details_and_redirects_to_success_when_cash_on_delivery(): void
    {
        $order = Order::factory()->create();
        Shipping::factory()->create([
            Shipping::NAME => ShippingMethod::PACKETA_HOME_DELIVERY->value,
        ]);

        $product = Product::factory()->create();

        $payload = [
            Order::ID => $order->id,
            Order::EMAIL => $order->email,
            Order::FIRSTNAME => $order->firstname,
            Order::SURNAME => $order->surname,
            Order::PHONE => $order->phone,
            Order::STREET => $order->street,
            Order::HOUSE_NUMBER => $order->house_number,
            Order::CITY => $order->city,
            Order::POSTAL_CODE => $order->postal_code,
            Order::COUNTRY => $order->country,
            Order::PAYMENT_METHOD => \App\Support\Enums\PaymentMethod::CASH_ON_DELIVERY->value,
            Order::AGREE_TERMS => true,
            Order::CONFIRM_AGE => true,
            Order::SUBSCRIBE_NEWSLETTER => true,
            Order::SHIPPING_TYPE => ShippingMethod::PACKETA_HOME_DELIVERY->value,
            Order::ZBOX_ID => null,
            Order::ZBOX_NAME => null,
            Product::TABLE => [
                [
                    Product::ID => $product->id,
                    OrderProduct::QUANTITY => 2,
                ],
            ],
        ];

        $service = Mockery::mock(IOrderService::class);
        $service->shouldReceive('fillOrderDetails')
            ->once()
            ->andReturnTrue();
        $service->shouldReceive('updateOrderStatus')
            ->once()
            ->with($order->id, OrderStatus::PENDING);

        $this->app->instance(IOrderService::class, $service);

        $response = $this->post(
            route(RouteNamesCheckout::PERSONAL_DETAILS_SUBMIT, ['order_id' => $order->id]),
            $payload
        );

        $response->assertRedirect(route(RouteNamesCheckout::SUCCESS, ['order_id' => $order->id]));
    }

    /** @test */
    public function it_redirects_back_with_error_when_order_update_fails(): void
    {
        $order = Order::factory()->create();

        $product = Product::factory()->create();

        $payload = [
            Order::ID => $order->id,
            Order::EMAIL => $order->email,
            Order::FIRSTNAME => $order->firstname,
            Order::SURNAME => $order->surname,
            Order::PHONE => $order->phone,
            Order::STREET => $order->street,
            Order::HOUSE_NUMBER => $order->house_number,
            Order::CITY => $order->city,
            Order::POSTAL_CODE => $order->postal_code,
            Order::COUNTRY => $order->country,
            Order::PAYMENT_METHOD => \App\Support\Enums\PaymentMethod::CARD->value,
            Order::AGREE_TERMS => true,
            Order::CONFIRM_AGE => true,
            Order::SUBSCRIBE_NEWSLETTER => true,
            Order::SHIPPING_TYPE => ShippingMethod::PACKETA_HOME_DELIVERY->value,
            Order::ZBOX_ID => null,
            Order::ZBOX_NAME => null,
            Product::TABLE => [
                [
                    Product::ID => $product->id,
                    OrderProduct::QUANTITY => 2,
                ],
            ],
        ];

        $service = Mockery::mock(IOrderService::class);
        $service->shouldReceive('fillOrderDetails')
            ->once()
            ->andReturnFalse();

        $this->app->instance(IOrderService::class, $service);

        $response = $this->from(route(RouteNamesCheckout::PERSONAL_DETAILS_STEP, ['order_id' => $order->id]))
            ->post(route(RouteNamesCheckout::PERSONAL_DETAILS_SUBMIT, ['order_id' => $order->id]), $payload);

        $response->assertRedirect(route(RouteNamesCheckout::PERSONAL_DETAILS_STEP, ['order_id' => $order->id]));
        $response->assertSessionHasErrors(['order' => __('errors.order_update_failed')]);
    }

    /** @test */
    public function it_redirects_to_stripe_session_url(): void
    {
        $order = Order::factory()->create();

        $product = Product::factory()->create([
            Product::PRICE => 10.00,
            Product::NAME => 'Test product',
        ]);

        $order->products()->attach($product->id, [
            OrderProduct::QUANTITY => 1,
            OrderProduct::PRICE => $product->price,
        ]);

        $shipping = Shipping::factory()->packetaHomeDelivery()->create();
        $order->shipping()->associate($shipping);
        $order->save();

        // Mock StripeService first
        $mockStripeService = Mockery::mock(IStripeService::class);
        $mockStripeService->shouldReceive('createStripeSession')
            ->once()
            ->with(Mockery::on(fn ($passedOrder) => $passedOrder->id === $order->id))
            ->andReturn('https://stripe.test/session-url');
        $this->app->instance(IStripeService::class, $mockStripeService);

        // Then mock OrderRepository
        $mockOrderRepo = Mockery::mock(IOrderRepository::class);
        $mockOrderRepo->shouldReceive('findWithProducts')
            ->once()
            ->with($order->id)
            ->andReturn($order);
        $this->app->instance(IOrderRepository::class, $mockOrderRepo);

        $response = $this->get(route(RouteNamesCheckout::PAYMENT, ['order_id' => $order->id]));

        $response->assertRedirect('https://stripe.test/session-url');
    }

    /** @test */
    public function it_displays_order_success_view(): void
    {
        $order = Order::factory()->create();

        $mockOrderService = Mockery::mock(IOrderService::class);
        $mockOrderService->shouldReceive('handleOrderStatusAndView')
            ->once()
            ->with($order->id, ViewNamesCheckout::STEP_CONFIRM_ORDER, OrderStatus::PENDING)
            ->andReturn(view(ViewNamesCheckout::STEP_CONFIRM_ORDER));
        $this->app->instance(IOrderService::class, $mockOrderService);

        $response = $this->get(route(RouteNamesCheckout::SUCCESS, ['order_id' => $order->id]));

        $response->assertStatus(200);
        $response->assertViewIs(ViewNamesCheckout::STEP_CONFIRM_ORDER);
    }

    /** @test */
    public function it_displays_order_failure_view(): void
    {
        $order = Order::factory()->create();

        $mockOrderService = Mockery::mock(IOrderService::class);
        $mockOrderService->shouldReceive('handleOrderStatusAndView')
            ->once()
            ->with($order->id, ViewNamesCheckout::STEP_ORDER_ERROR, OrderStatus::CANCELLED)
            ->andReturn(view(ViewNamesCheckout::STEP_ORDER_ERROR));
        $this->app->instance(IOrderService::class, $mockOrderService);

        $response = $this->get(route(RouteNamesCheckout::FAILURE, ['order_id' => $order->id]));

        $response->assertStatus(200);
        $response->assertViewIs(ViewNamesCheckout::STEP_ORDER_ERROR);
    }
}
