<?php

namespace App\Support\Constants\RouteNames\Admin;

class RouteNamesAdmin
{
    public const DASHBOARD = 'admin.dashboard';
    public const LOGIN = 'admin.login';
    public const LOGIN_POST = 'admin.login-post';
    public const LOGOUT = 'admin.logout';

// Orders
    public const ORDERS = 'admin.orders';
    public const ORDERS_SHOW = 'admin.orders.show';
    public const ORDERS_UPDATE_STATUS = 'admin.orders.updateStatus';
    public const ORDERS_INVOICE = 'admin.orders.invoice';

// Products
    public const PRODUCTS = 'admin.products';
    public const PRODUCTS_CREATE = 'admin.products.create';
    public const PRODUCTS_STORE = 'admin.products.store';
    public const PRODUCTS_SHOW = 'admin.products.show';
    public const PRODUCTS_UPDATE = 'admin.products.update';
    public const PRODUCTS_DELETE = 'admin.products.delete';
    public const PRODUCTS_EDIT = 'admin.products.edit';

// Newsletters
    public const NEWSLETTERS = 'admin.newsletters';
    public const NEWSLETTERS_TOGGLE = 'admin.newsletters.toggle';
    public const NEWSLETTERS_DESTROY = 'admin.newsletters.destroy';
    public const NEWSLETTERS_SEND = 'admin.newsletters.send';
    public const NEWSLETTERS_SEND_POST = 'admin.newsletters.send.post';

// Settings
    public const SETTINGS = 'admin.settings';
    public const SETTINGS_UPDATE = 'admin.settings.update';

// Logs
    public const LOGS = 'admin.logs';
    public const LOGS_CLEAR = 'admin.logs.clear';

// Shippings
    public const SHIPPINGS = 'admin.shippings.index';
    public const SHIPPINGS_UPDATE = 'admin.shippings.edit';
    public const SHIPPINGS_UPDATE_PATCH = 'admin.shippings.update';

}
