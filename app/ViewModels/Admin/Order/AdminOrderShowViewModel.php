<?php

namespace App\ViewModels\Admin\Order;

use App\Models\Order\Order;
use App\ViewModels\BaseViewModel;

class AdminOrderShowViewModel extends BaseViewModel implements IAdminOrderShowViewModel
{
    public function __construct(public readonly Order $order)
    {
    }

    public function getOrder(): Order
    {
        return $this->order;
    }
}
