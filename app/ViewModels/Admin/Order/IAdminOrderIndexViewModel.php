<?php

namespace App\ViewModels\Admin\Order;

use App\ViewModels\IBaseViewModel;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface IAdminOrderIndexViewModel extends IBaseViewModel
{
    public function getOrders(): LengthAwarePaginator;
    public function getColumns(): array;
}
