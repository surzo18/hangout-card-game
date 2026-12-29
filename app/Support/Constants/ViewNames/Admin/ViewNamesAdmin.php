<?php

namespace App\Support\Constants\ViewNames\Admin;

class ViewNamesAdmin
{
    // --- Auth ---
    public const LOGIN = 'pages.admin.login';
    public const LOGIN_POST = 'admin.login-post';
    public const LOGOUT = 'admin.logout';

    // Dashboard
    public const DASHBOARD = 'pages.admin.dashboard';

    // Orders
    public const ORDERS = 'pages.admin.orders.index';
    public const ORDERS_SHOW = 'pages.admin.orders.show';
    public const ORDERS_UPDATE_STATUS = 'pages.admin.orders.updateStatus';
    public const ORDERS_INVOICE = 'pages.admin.orders.invoice';

    // Payments
    public const PAYMENT_STEP_EMAIL = 'pages.payment.step-email';


    // Products
    public const PRODUCTS = 'pages.admin.products.index';
    public const PRODUCTS_SHOW = 'pages.admin.products.show';
    public const PRODUCTS_CREATE = 'pages.admin.products.create';
    public const PRODUCTS_STORE = 'pages.admin.products.store';
    public const PRODUCTS_UPDATE = 'pages.admin.products.update';
    public const PRODUCTS_DELETE = 'pages.admin.products.delete';

    // Newsletters
    public const NEWSLETTERS = 'pages.admin.newsletters.index';
    public const NEWSLETTERS_TOGGLE = 'pages.admin.newsletters.toggle';
    public const NEWSLETTERS_DESTROY = 'pages.admin.newsletters.destroy';
    public const NEWSLETTERS_SEND = 'pages.admin.newsletters.send';
    public const NEWSLETTERS_SEND_POST = 'pages.admin.newsletters.send.post';

    // Settings
    public const SETTINGS = 'pages.admin.settings.index';
    public const SETTINGS_UPDATE = 'admin.settings.update';

    // Logs
    public const LOGS = 'pages.admin.logs.index';
    public const LOGS_CLEAR = 'pages.admin.logs.clear';

    // Shipping
    public const SHIPPINGS = 'pages.admin.shippings.index';
    public const SHIPPINGS_SHOW = 'pages.admin.shippings.show';
    public const SHIPPINGS_UPDATE = 'pages.admin.shippings.edit';
}
