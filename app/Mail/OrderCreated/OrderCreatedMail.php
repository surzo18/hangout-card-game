<?php

namespace App\Mail\OrderCreated;

use App\Mail\BaseMail;
use App\Models\Order\Order;
use App\Support\Constants\EmailViewNames\EmailViewNames;

/**
 * Class OrderConfirmationMail
 *
 * Email sent to customer after placing an order.
 */
class OrderCreatedMail extends BaseMail
{
    /**
     * @param Order $order The confirmed order.
     */
    public function __construct(public readonly Order $order)
    {
    }

    /**
     * Email subject line (localized).
     */
    protected function subjectText(): string
    {
        return __('emails.order_created.subject', ['order_id' => $this->order->id]);
    }

    /**
     * Blade view path for the email body.
     */
    protected function viewPath(): string
    {
        return EmailViewNames::ORDER_CREATED;
    }

    /**
     * Data passed to the view.
     */
    protected function viewData(): array
    {
        return ['order' => $this->order];
    }
}
