<?php

namespace App\ViewModels\Shipping;

use App\Models\Shipping\Shipping;
use App\ViewModels\BaseViewModel;
use Illuminate\Support\Collection;

/**
 * ViewModel for displaying/editing a shipping option.
 */
class ShippingViewModel extends BaseViewModel
{
    public function __construct(
        public readonly ?Shipping $shipping = null,
        public readonly ?Collection $shippings = null
    ) {}

    /**
     * Get column definitions for the shipping index table.
     *
     * @return array
     */
    public function getColumns(): array
    {
        return [
            'Názov',
            'Cena',
            'Aktívne',
            'Akcie',
        ];
    }
}

