<?php

namespace App\Mail\OrderProcessing;

use App\Mail\BaseMail;
use App\Models\Order\Order;
use App\Support\Constants\EmailViewNames\EmailViewNames;

/**
 * Class OrderProcessingMail
 *
 * Represents the email sent when an order is marked as processing.
 *
 * @package App\Mail\OrderProcessing
 */
class OrderProcessingMail extends BaseMail
{
    /**
     * OrderProcessingMail constructor.
     *
     * @param Order $order The order currently being processed.
     */
    public function __construct(public readonly Order $order) {}

    /**
     * Define the subject text for the email.
     *
     * @return string
     */
    protected function subjectText(): string
    {
        return __('emails.order_processing.subject', ['order_number' => $this->order->order_number]);
    }

    /**
     * Define the view path for the email template.
     *
     * @return string
     */
    protected function viewPath(): string
    {
        return EmailViewNames::ORDER_PROCESSING;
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
