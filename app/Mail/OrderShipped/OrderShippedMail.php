<?php

namespace App\Mail\OrderShipped;

use App\Mail\BaseMail;
use App\Models\Order\Order;
use App\Support\Constants\EmailViewNames\EmailViewNames;

/**
 * Class OrderShippedMail
 *
 * Represents the email sent when an order has been shipped.
 *
 * @package App\Mail\OrderShipped
 */
class OrderShippedMail extends BaseMail
{
    /**
     * OrderShippedMail constructor.
     *
     * @param Order $order The shipped order instance.
     */
    public function __construct(public readonly Order $order) {}

    /**
     * Define the subject text for the email.
     *
     * @return string
     */
    protected function subjectText(): string
    {
        return __('emails.order_shipped.subject', ['order_id' => $this->order->order_number]);
    }

    /**
     * Define the view path for the email template.
     *
     * @return string
     */
    protected function viewPath(): string
    {
        return EmailViewNames::ORDER_SHIPPED;
    }

    /**
     * Data to be passed to the email Blade view.
     *
     * @return array<string, mixed>
     */
    protected function viewData(): array
    {
        return ['order' => $this->order];
    }
}
