<?php

namespace App\Services\Shipping;

use App\Repositories\Shipping\IShippingRepository;
use App\Services\BaseService;
use App\ViewModels\Shipping\ShippingViewModel;

/**
 * Service for handling business logic related to Shipping.
 */
class ShippingService extends BaseService implements IShippingService
{
    public function __construct(
        protected readonly IShippingRepository $shippingRepository
    ) {}

    public function update(string $id, array $data): void
    {
        $shipping = $this->shippingRepository->find($id);
        $this->shippingRepository->update($shipping, $data);
    }
}
