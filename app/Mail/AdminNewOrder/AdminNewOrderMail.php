<?php

namespace App\Mail\AdminNewOrder;

use App\Mail\BaseMail;
use App\Models\Order\Order;
use App\Support\Constants\EmailViewNames\EmailViewNames;

/**
 * Class AdminNewOrderNotification
 *
 * This email is sent to administrators when a new order is placed.
 */
class AdminNewOrderMail extends BaseMail
{
    /**
     * @param Order $order The newly placed order.
     */
    public function __construct(public readonly Order $order)
    {
    }

    /**
     * Get the localized subject of the email.
     */
    protected function subjectText(): string
    {
        return __('emails.order_created.admin_new_order_subject');
    }

    /**
     * Get the Blade view path for the email body.
     */
    protected function viewPath(): string
    {
        return EmailViewNames::ADMIN_NEW_ORDER_NOTIFICATION;
    }

    /**
     * Variables passed to the Blade view.
     *
     * @return array<string, mixed>
     */
    protected function viewData(): array
    {
        return [
            'order' => $this->order,
        ];
    }
}
