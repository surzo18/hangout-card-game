<?php

namespace Tests\Feature\Controller\Admin;

use App\Models\Order\Order;
use App\Models\Product\Product;
use App\Models\Shipping\Shipping;
use App\Models\User\User;
use App\Services\Order\OrderService;
use App\Support\Constants\RouteNames\Admin\RouteNamesAdmin;
use App\Support\Enums\OrderStatus;
use App\Support\Enums\ShippingMethod;
use Exception;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery;
use Tests\TestCase;

class AdminOrderControllerTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            User::IS_ADMIN => true,
        ]);

        $this->actingAs($this->admin);
    }

    /** @test */
    public function it_displays_order_index_page(): void
    {
        Order::factory()->count(5)->create();

        $response = $this->get(route(RouteNamesAdmin::ORDERS));

        $response->assertOk();
        $response->assertViewIs('pages.admin.orders.index');
        $response->assertSee('Order N.');
        $response->assertSee('Created at');
    }

    /** @test */
    public function it_filters_orders_by_status(): void
    {
        Order::factory()->create([
            Order::STATUS => OrderStatus::COMPLETED,
            Order::EMAIL => 'completed@example.com',
        ]);

        Order::factory()->create([
            Order::STATUS => OrderStatus::PENDING,
            Order::EMAIL => 'pending@example.com',
        ]);

        $response = $this->get(route(RouteNamesAdmin::ORDERS, [
            'status' => OrderStatus::COMPLETED->value,
        ]));

        $response->assertOk();
        $response->assertSee('completed@example.com');
        $response->assertDontSee('pending@example.com');
    }

    /** @test */
    public function it_displays_paginated_orders(): void
    {
        Order::factory()->count(15)->create();

        $response = $this->get(route(RouteNamesAdmin::ORDERS));

        $response->assertOk();
    }

    /** @test */
    public function it_displays_order_details(): void
    {
        $shipping = Shipping::factory()->packetaHomeDelivery()->create();

        $order = Order::factory()->create([
            Order::FIRSTNAME => 'John',
            Order::SURNAME => 'Doe',
            Order::EMAIL => 'john@example.com',
            Order::STATUS => OrderStatus::PROCESSING,
            Order::ORDER_NUMBER => '123456',
            Order::SHIPPING_TYPE => $shipping->getKey(),
        ]);

        $product = Product::factory()->create([
            Product::PRICE => 990,
        ]);

        $order->products()->attach($product->id, [
            'quantity' => 1,
            'price' => $product->price,
        ]);

        $response = $this->get(route(RouteNamesAdmin::ORDERS_SHOW, $order->getKey()));

        $response->assertOk();
        $response->assertSee('123456');
        $response->assertSee('John Doe');
        $response->assertSee('john@example.com');
        $response->assertSee(OrderStatus::PROCESSING->label());
    }

    /** @test */
    public function it_updates_order_status_successfully(): void
    {
        $order = Order::factory()->create([
            Order::STATUS => OrderStatus::PENDING,
        ]);

        $response = $this->patch(route(RouteNamesAdmin::ORDERS_UPDATE_STATUS, [
            'order' => $order,
            'order_status' => OrderStatus::SHIPPED->value,
        ]));

        $response->assertRedirect(route(RouteNamesAdmin::ORDERS_SHOW, $order->getKey()));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas(Order::TABLE, [
            Order::ID => $order->getKey(),
            Order::STATUS => OrderStatus::SHIPPED->value,
        ]);
    }

    /** @test */
    public function it_fails_to_update_status_with_invalid_enum(): void
    {
        $order = Order::factory()->create();

        $response = $this->patch(route(RouteNamesAdmin::ORDERS_UPDATE_STATUS, [
            'order' => $order,
            'order_status' => 'non-existent-status',
        ]));

        $response->assertStatus(404); // or 422 if custom validation is applied
    }

    /** @test */
    public function it_handles_exceptions_and_logs_error(): void
    {
        $mock = Mockery::mock(OrderService::class);
        $mock->shouldReceive('updateOrderStatus')
            ->andThrow(new Exception('Simulated error'));

        $this->app->instance(OrderService::class, $mock);

        $order = Order::factory()->create();

        $response = $this->patch(route(RouteNamesAdmin::ORDERS_UPDATE_STATUS, [
            'order' => $order,
            'order_status' => OrderStatus::PROCESSING->value,
        ]));

        $response->assertRedirect();
        $response->assertSessionHasErrors(['error' => 'Failed to update order status.']);
    }

    /** @test */
    public function it_generates_invoice_pdf_for_order(): void
    {
        $shipping = Shipping::factory()->specific(ShippingMethod::PACKETA_HOME_DELIVERY);

        $order = Order::factory()->create([
            Order::STATUS => OrderStatus::COMPLETED,
        ]);

        $product = Product::factory()->create([
            Product::PRICE => 990,
        ]);

        $order->products()->attach($product->id, [
            'quantity' => 2,
            'price' => $product->price,
        ]);

        $response = $this->get(route(RouteNamesAdmin::ORDERS_INVOICE, [
            'order_id' => $order->getKey(),
        ]));

        $response->assertOk();
        $response->assertHeader('content-disposition', 'attachment; filename=invoice_' . $order->order_number . '.pdf');
        $this->assertStringStartsWith('%PDF', $response->getContent()); // crude check if response is PDF
    }
}
