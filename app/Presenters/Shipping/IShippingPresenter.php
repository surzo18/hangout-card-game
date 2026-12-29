<?php

namespace App\Presenters\Shipping;

use App\Models\Product\Product;
use App\Models\Shipping\Shipping;
use App\Presenters\IBasePresenter;
use Illuminate\Support\Collection;

interface IShippingPresenter extends IBasePresenter
{
    /**
     * Get a single shipping model for detail/edit views.
     *
     * @return Shipping
     */
    public function shipping(): Shipping;

    /**
     * Get a collection of shipping models for index view.
     *
     * @return Collection<int, Shipping>
     */
    public function shippings(): Collection;
}
