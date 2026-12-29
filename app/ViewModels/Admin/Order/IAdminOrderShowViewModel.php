<?php

namespace App\ViewModels\Admin\Order;

use App\Models\Order\Order;
use App\ViewModels\IBaseViewModel;

interface IAdminOrderShowViewModel extends IBaseViewModel
{
    /**
     * Get the order entity.
     *
     * @return Order
     */
    public function getOrder(): Order;
}
