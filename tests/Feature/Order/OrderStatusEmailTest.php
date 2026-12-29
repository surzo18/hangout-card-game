<?php

namespace Tests\Feature\Order;

use App\Mail\OrderCreated\OrderCreatedMail;
use App\Mail\OrderProcessing\OrderProcessingMail;
use App\Mail\OrderShipped\OrderShippedMail;
use App\Mail\OrderCompleted\OrderCompletedMail;
use App\Models\Order\Order;
use App\Models\Shipping\Shipping;
use App\Models\User\User;
use App\Support\Constants\RouteNames\Admin\RouteNamesAdmin;
use App\Support\Enums\OrderStatus;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

/**
 * Class OrderStatusEmailTest
 *
 * Feature tests verifying that appropriate emails are sent when an order status is updated by an admin.
 */
class OrderStatusEmailTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Set up test data before each test.
     *
     * Creates at least one shipping method for order factory dependency.
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutMiddleware(\App\Http\Middleware\AdminMiddleware::class);
        Shipping::factory()->create([
            Shipping::NAME => \App\Support\Enums\ShippingMethod::COURIER->value,
        ]);
    }

    /** @test */
    public function it_sends_order_created_email(): void
    {
        $this->assertSendsStatusEmail(OrderStatus::CREATED, OrderCreatedMail::class);
    }

    /** @test */
    public function it_sends_order_processing_email(): void
    {
        $this->assertSendsStatusEmail(OrderStatus::PROCESSING, OrderProcessingMail::class);
    }

    /** @test */
    public function it_sends_order_shipped_email(): void
    {
        $this->assertSendsStatusEmail(OrderStatus::SHIPPED, OrderShippedMail::class);
    }

    /** @test */
    public function it_sends_order_completed_email(): void
    {
        $this->assertSendsStatusEmail(OrderStatus::COMPLETED, OrderCompletedMail::class);
    }

    /**
     * Assert that a status change triggers the correct email to be sent.
     *
     * @param OrderStatus $status Status to apply to the order.
     * @param string $mailClass Mailable class that should be sent.
     * @return void
     */
    protected function assertSendsStatusEmail(OrderStatus $status, string $mailClass): void
    {
        Mail::fake();

        $order = Order::factory()->create();

        $this->actingAsAdmin();

        $response = $this->patch(route(RouteNamesAdmin::ORDERS_UPDATE_STATUS, [
            'order' => $order->id,
            'order_status' => $status->value,
        ]));

        $response->assertRedirect();
        Mail::assertSent($mailClass, fn($mail) => $mail->hasTo($order->email));
    }

    /**
     * Authenticate as a dummy admin user.
     *
     * @return void
     */
    protected function actingAsAdmin(): void
    {
        $admin = User::factory()->create();
        $this->actingAs($admin);
    }
}
