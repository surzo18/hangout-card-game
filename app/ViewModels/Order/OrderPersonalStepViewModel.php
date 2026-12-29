<?php

namespace App\ViewModels\Order;

use App\Models\Order\Order;
use App\Models\Product\Product;
use App\ViewModels\BaseViewModel;
use Illuminate\Support\Collection;

/**
 * Class OrderPersonalStepViewModel
 *
 * View model for the personal details step of the checkout process.
 * Carries the necessary order ID to render and route this step correctly.
 *
 * @property-read string $orderId UUID of the order associated with this step
 */
final class OrderPersonalStepViewModel extends BaseViewModel implements IOrderPersonalStepViewModel
{
    /**
     * Constructor.
     *
     * @param Order $order being processed
     */
    public function __construct(
        public readonly Order $order,
        public readonly Collection $shippings,
        public readonly ?Product $product = null,
    ) {}
}
