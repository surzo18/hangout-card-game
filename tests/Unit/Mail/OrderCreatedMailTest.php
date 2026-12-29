<?php

namespace Tests\Unit\Mail;

use App\Mail\OrderCreated\OrderCreatedMail;
use App\Models\Order\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderCreatedMailTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_renders_order_created_mail_view(): void
    {
        $order = Order::factory()->create();

        $mail = new OrderCreatedMail($order);
        $html = $mail->render();

        $this->assertStringContainsString((string) $order->order_number, $html);
        $this->assertStringContainsString(__('emails.order_created.heading'), $html);
    }
}
