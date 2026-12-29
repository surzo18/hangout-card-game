<?php

namespace App\Presenters\Shipping;

use App\Models\Shipping\Shipping;
use App\Presenters\BasePresenter;
use App\ViewModels\Shipping\ShippingViewModel;
use Illuminate\Support\Collection;

/**
 * Class ShippingPresenter
 *
 * Presenter responsible for preparing data for shipping views.
 */
class ShippingPresenter extends BasePresenter
{
    /**
     * ShippingPresenter constructor.
     *
     * @param ShippingViewModel $vm The view model containing shipping data.
     */
    public function __construct(ShippingViewModel $vm)
    {
        parent::__construct($vm);
    }

    /**
     * Get a single shipping model for detail/edit views.
     *
     * @return Shipping
     */
    public function shipping(): Shipping
    {
        return $this->viewModel->shipping;
    }

    /**
     * Get a collection of shipping models for index view.
     *
     * @return Collection<int, Shipping>
     */
    public function shippings(): Collection
    {
        return $this->viewModel->shippings ?? collect();
    }
}
