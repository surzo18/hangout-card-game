<?php

namespace App\Repositories\Order;

use App\DTO\Order\OrderFilterDTO;
use App\Models\Order\Order;
use App\Repositories\IWriteableModelRepository;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use DateTimeInterface;

/**
 * Interface IOrderRepository
 *
 * Contract for repository operations specific to the Order model.
 */
interface IOrderRepository extends IWriteableModelRepository
{
    /**
     * Find an order with related products by ID.
     *
     * @param string $id Order ID.
     * @return Order
     */
    public function findWithProducts(string $id): Order;

    /**
     * Retrieve filtered and paginated orders based on the given criteria.
     *
     * @param OrderFilterDTO $filterDTO Filter data object.
     * @return LengthAwarePaginator Paginated result set.
     */
    public function getFilteredOrders(OrderFilterDTO $filterDTO): LengthAwarePaginator;

    /**
     * Retrieve all stale orders with CREATED status older than the given timestamp.
     *
     * @param DateTimeInterface $threshold Datetime threshold.
     * @return Collection<int, Order>
     */
    public function getStaleCreatedOrders(DateTimeInterface $threshold): Collection;

    /**
     * Count all orders in a pending-like state.
     *
     * @return int
     */
    public function getPendingOrderCount(): int;
}
