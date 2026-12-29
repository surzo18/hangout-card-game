<?php

namespace App\Services\Order;

use App\Services\IBaseService;
use App\Support\Enums\OrderStatus;

interface IOrderService extends IBaseService
{
    public function updateOrderStatus(string $orderId, OrderStatus $status): void;

}
