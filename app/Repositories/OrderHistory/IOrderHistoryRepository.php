<?php

namespace App\Repositories\OrderHistory;

use App\Models\OrderHistory\OrderHistory;
use App\Repositories\IWriteableModelRepository;
use App\Support\Enums\OrderStatus;

/**
 * Interface IOrderHistoryRepository
 *
 * Defines contract for managing order history.
 */
interface IOrderHistoryRepository extends IWriteableModelRepository
{
    /**
     * Create a new order history record.
     *
     * @param string $orderId
     * @param OrderStatus $status
     * @param string|null $note
     * @param string|null $userId
     * @return OrderHistory
     */
    public function createHistory(
        string $orderId,
        OrderStatus $status,
        ?string $note = null,
        ?string $userId = null
    ): OrderHistory;
}
