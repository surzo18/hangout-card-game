<?php

namespace App\Support\Constants\EmailViewNames;

/**
 * Class EmailViewNames
 *
 * Centralized constants for email Blade view paths.
 */
class EmailViewNames
{
    public const NEWSLETTER = 'emails.newsletter';
    public const ADMIN_NEW_ORDER_NOTIFICATION = 'emails.admin-new-order-notification';
    public const CUSTOMER_INVOICE = 'emails.customer-invoice';
    public const ORDER_COMPLETED = 'emails.order-completed';
    public const ORDER_CREATED = 'emails.order-created';
    public const ORDER_PROCESSING = 'emails.order-processing';
    public const ORDER_SHIPPED = 'emails.order-shipped';

}
