<?php

namespace Tests\Feature\Order;

use App\Mail\AdminNewOrder\AdminNewOrderMail;
use App\Mail\OrderCreated\OrderCreatedMail;
use App\Models\Order\Order;
use App\Services\Order\OrderService;
use App\Support\Enums\OrderStatus;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class OrderEmailTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_sends_order_confirmation_emails_when_status_is_pending(): void
    {
        Mail::fake();

        $order = Order::factory()->create();

        /** @var OrderService $service */
        $service = app(OrderService::class);
        $service->handleOrderStatusAndView(
            $order->id,
            'emails.order-created',
            OrderStatus::PENDING
        );

        Mail::assertSent(OrderCreatedMail::class, fn ($mail) => $mail->hasTo($order->email));
        Mail::assertSent(AdminNewOrderMail::class, fn ($mail) => $mail->hasTo('store@example.com'));
    }
}
