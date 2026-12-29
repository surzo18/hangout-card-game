<?php

namespace App\Mail\OrderCompleted;

use App\Mail\BaseMail;
use App\Models\Order\Order;
use App\Support\Constants\EmailViewNames\EmailViewNames;

/**
 * Class OrderCompletedMail
 *
 * Represents the email sent when an order is marked as completed.
 *
 * @package App\Mail\OrderCompleted
 */
class OrderCompletedMail extends BaseMail
{
    /**
     * OrderCompletedMail constructor.
     *
     * @param Order $order The completed order.
     */
    public function __construct(public readonly Order $order) {}

    /**
     * Define the subject text for the email.
     *
     * @return string
     */
    protected function subjectText(): string
    {
        return __('emails.order_completed.subject', ['order_id' => $this->order->order_number]);
    }

    /**
     * Define the Blade view path for this email.
     *
     * @return string
     */
    protected function viewPath(): string
    {
        return EmailViewNames::ORDER_COMPLETED;
    }

    /**
     * Provide data for the Blade view.
     *
     * @return array<string, mixed>
     */
    protected function viewData(): array
    {
        return ['order' => $this->order];
    }
}
