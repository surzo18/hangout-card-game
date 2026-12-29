<?php

namespace App\Repositories\OrderHistory;

use App\Models\OrderHistory\OrderHistory;
use App\Repositories\WriteableModelRepository;
use App\Support\Enums\OrderStatus;

/**
 * Class OrderHistoryRepository
 *
 * Handles logging of order status changes.
 */
class OrderHistoryRepository extends WriteableModelRepository implements IOrderHistoryRepository
{
    /**
     * Create a new order history entry.
     *
     * @param string $orderId Order UUID.
     * @param OrderStatus $status Status to log.
     * @param string|null $note Optional note describing the change.
     * @param string|null $userId Optional ID of the user making the change.
     * @return OrderHistory
     */
    public function createHistory(
        string $orderId,
        OrderStatus $status,
        ?string $note = null,
        ?string $userId = null
    ): OrderHistory {
        return OrderHistory::create([
            OrderHistory::ORDER_ID => $orderId,
            OrderHistory::USER_ID => $userId,
            OrderHistory::STATUS => $status,
            OrderHistory::NOTE => $note,
        ]);
    }
}
