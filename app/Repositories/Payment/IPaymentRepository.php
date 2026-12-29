<?php

namespace App\Repositories\Payment;

use App\Models\Payment\Payment;
use App\Repositories\IWriteableModelRepository;

/**
 * Interface IPaymentRepository
 *
 * Contract for handling payment-related data access.
 */
interface IPaymentRepository extends IWriteableModelRepository
{
    /**
     * Create a payment record for a specific order.
     *
     * @param string $orderId
     * @param array<string, mixed> $data
     * @return Payment
     */
    public function createForOrder(string $orderId, array $data): Payment;

    /**
     * Retrieve a payment by order ID.
     *
     * @param string $orderId
     * @return Payment|null
     */
    public function getByOrderId(string $orderId): ?Payment;
}
