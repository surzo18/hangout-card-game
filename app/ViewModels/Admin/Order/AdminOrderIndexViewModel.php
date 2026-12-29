<?php

namespace App\ViewModels\Admin\Order;

use App\ViewModels\BaseViewModel;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class AdminOrderIndexViewModel extends BaseViewModel implements IAdminOrderIndexViewModel
{
    public function __construct(
        protected LengthAwarePaginator $orders,
    )
    {
    }

    public function getOrders(): LengthAwarePaginator
    {
        return $this->orders;
    }

    public function getColumns(): array
    {
        return [
            'Order N.',
            'Created at',
            'Status',
            'Name Surname',
            'Delivery To',
            'Payment',
            'Email',
            'Actions',
        ];
    }
}
