<?php

namespace App\Repositories\Payment;

use App\Models\Payment\Payment;
use App\Repositories\WriteableModelRepository;

/**
 * Class PaymentRepository
 *
 * Handles data operations related to payments.
 */
class PaymentRepository extends WriteableModelRepository implements IPaymentRepository
{
    /**
     * Create a payment record for a specific order.
     *
     * @param string $orderId Order UUID.
     * @param array<string, mixed> $data Payment data (excluding order_id).
     * @return Payment
     */
    public function createForOrder(string $orderId, array $data): Payment
    {
        return Payment::create(array_merge($data, [
            Payment::ORDER_ID => $orderId,
        ]));
    }

    /**
     * Get the first payment associated with an order.
     *
     * @param string $orderId
     * @return Payment|null
     */
    public function getByOrderId(string $orderId): ?Payment
    {
        return Payment::where(Payment::ORDER_ID, $orderId)->first();
    }
}
