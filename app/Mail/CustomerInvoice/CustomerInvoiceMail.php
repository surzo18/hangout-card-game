<?php

namespace App\Mail\CustomerInvoice;

use App\Mail\BaseMail;
use App\Models\Order\Order;
use App\Support\Constants\EmailViewNames\EmailViewNames;

/**
 * Class CustomerInvoiceMail
 *
 * Email sent to customers with invoice details.
 */
class CustomerInvoiceMail extends BaseMail
{
    /**
     * @param Order $order The order associated with this invoice.
     */
    public function __construct(public readonly Order $order)
    {
    }

    /**
     * Email subject line.
     */
    protected function subjectText(): string
    {
        return __('emails.invoice_subject', ['order_id' => $this->order->id]);
    }

    /**
     * View path for the email content.
     */
    protected function viewPath(): string
    {
        return EmailViewNames::CUSTOMER_INVOICE;
    }

    /**
     * View data passed to the Blade template.
     */
    protected function viewData(): array
    {
        return [
            'order' => $this->order,
        ];
    }
}
