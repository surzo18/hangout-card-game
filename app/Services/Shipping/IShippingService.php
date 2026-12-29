<?php

namespace App\Services\Shipping;

use App\Services\IBaseService;
use App\ViewModels\Shipping\ShippingViewModel;

interface IShippingService extends IBaseService
{
    public function update(string $id, array $data): void;

}
