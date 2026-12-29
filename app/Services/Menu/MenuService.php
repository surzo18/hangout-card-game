<?php

namespace App\Services\Menu;

use App\Repositories\Order\OrderRepository;
use App\Services\Log\LogService;

/**
 * Class MenuService
 *
 * This service is responsible for generating the sidebar menu items
 * for the admin panel, including dynamic elements like pending order count.
 */
class MenuService
{
    /**
     * @var OrderRepository
     */
    protected OrderRepository $orderRepository;

    /**
     * @var LogService $logService
     */
    protected LogService $logService;


    /**
     * MenuService constructor.
     *
     * @param OrderRepository $orderRepository
     * @param LogService $logService
     */
    public function __construct(OrderRepository $orderRepository, LogService $logService)
    {
        $this->orderRepository = $orderRepository;
        $this->logService = $logService;
    }

    /**
     * Get sidebar menu items for the admin panel.
     *
     * @return array An array of menu items with text, URL, icon, and optional labels.
     */
    public function getSidebarItems(): array
    {
        // Get the count of pending orders
        $pendingOrders = $this->orderRepository->getPendingOrderCount();

        // Get logs number
        $errorCount = $this->logService->getErrorCount();
        $logLabel = $errorCount > 0 ? ($errorCount > 5 ? '⚠️' : $errorCount) : '';


        // Get the database host (IP address or hostname)
        $databaseIp = config('database.connections.mysql.host', 'Unknown');

        return [
            app()->environment('test') ? [
                'header' => 'Test Environment',
            ] : null,
            app()->environment('local') ? [
                'header' => 'Local Environment',
            ] : null,
            [
                'text' => 'Dashboard',
                'url' => 'admin',
                'icon' => 'fas fa-fw fa-desktop',
                'class' => '',
            ],
            [
                'text' => 'Orders',
                'url' => 'admin/orders',
                'icon' => 'fas fa-fw fa-shopping-cart',
                'label' => $pendingOrders > 0 ? $pendingOrders : '',
                'label_color' => 'success',
                'class' => '',
            ],
            [
                'text' => 'Products',
                'url' => 'admin/products',
                'icon' => 'fas fa-fw fa-box-open',
                'label_color' => 'info',
                'class' => '',
            ],
            [
                'text' => 'Payments',
                'url' => 'https://dashboard.stripe.com/payments',
                'icon' => 'fas fa-credit-card',
                'target' => '_blank',
            ],
            /*
            [
                'text' => 'Users',
                'url' => '',//route('admin.users.index'),
                'icon' => 'fas fa-users',
            ],
            */
            [
                'text' => 'Discounts',
                'url' => '',//route('admin.discounts.index'),
                'icon' => 'fas fa-tags',
            ],
            [
                'text' => 'Shipping',
                'icon' => 'fas fa-shipping-fast',
                'submenu' => [
                    [
                        'text' => 'Nastavenia',
                        'url' => 'admin/shippings',
                        'icon' => 'fas fa-list',
                    ],
                    [
                        'text' => 'Packeta (externé)',
                        'url' => 'https://client.packeta.com/sk/support/',
                        'icon' => 'fas fa-external-link-alt',
                        'target' => '_blank',
                    ],
                ],
            ],
            [
                'text' => 'Newsletters',
                'url' => 'admin/newsletters',
                'icon' => 'fas fa-fw fa-envelope',
                'class' => '',
            ],
            [
                'text' => 'Site settings',
                'url' => 'admin/settings',
                'icon' => 'fas fa-fw fa-cog',
                'class' => '',
            ],
            [
                'text' => 'Logs',
                'url' => 'admin/logs',
                'icon' => 'fas fa-fw fa-exclamation-triangle',
                'label' => $logLabel,
                'label_color' => '',
                'class' => '',
            ],
            [
                'text' => '',
                'url'  => '#',
                'icon' => 'fas fa-fw fa-database',
                'class' => '',
                'label' => $databaseIp,
                'label_color' => 'info',
            ],
        ];
    }
}
