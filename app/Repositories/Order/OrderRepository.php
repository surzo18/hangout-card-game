<?php

namespace App\Repositories\Order;

use App\DTO\Order\OrderFilterDTO;
use App\Models\Order\Order;
use App\Models\Product\Product;
use App\Repositories\WriteableModelRepository;
use App\Support\Enums\OrderStatus;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Class OrderRepository
 *
 * Pure repository for data access related to orders.
 * @extends WriteableModelRepository<Order>
 */
class OrderRepository extends WriteableModelRepository implements IOrderRepository
{

    public function findById(string $id): Order
    {
        /** @var Order */
        return $this->query()->findOrFail($id);
    }

    public function updateOrderStatus(Order $order, OrderStatus $status): Order
    {
        $order->status = $status;
        $order->save();

        return $order;
    }


    /**
     * Load order with related products.
     */
    public function findWithProducts(string $id): Order
    {
        return $this->query()
            ->with(Product::TABLE)
            ->findOrFail($id);
    }

    /**
     * Retrieve orders matching filters.
     */
    public function getFilteredOrders(OrderFilterDTO $filterDTO): LengthAwarePaginator
    {
        return $this->query()
            ->when($filterDTO->status, fn($q) => $q->where(Order::STATUS, $filterDTO->status))
            ->when($filterDTO->email, fn($q) => $q->where(Order::EMAIL, 'like', '%' . $filterDTO->email . '%'))
            ->when($filterDTO->name, function ($q) use ($filterDTO) {
                $q->where(function ($sub) use ($filterDTO) {
                    $sub->where(Order::FIRSTNAME, 'like', '%' . $filterDTO->name . '%')
                        ->orWhere(Order::SURNAME, 'like', '%' . $filterDTO->name . '%');
                });
            })
            ->when($filterDTO->orderNumber, fn($q) => $q->where(Order::ORDER_NUMBER, $filterDTO->orderNumber))
            ->orderByDesc(Order::CREATED_AT)
            ->paginate($filterDTO->perPage);
    }

    /**
     * Get orders with CREATED status older than threshold.
     */
    public function getStaleCreatedOrders(DateTimeInterface $threshold): Collection
    {
        return $this->query()
            ->where(Order::STATUS, OrderStatus::CREATED->value)
            ->where(Order::CREATED_AT, '<', $threshold)
            ->get();
    }

    /**
     * Count all orders currently in a pending-like state.
     *
     * This includes statuses such as CREATED, AWAITING_PAYMENT, PENDING, PREORDERED, DELAYED, ON_HOLD.
     *
     * @return int Number of matching orders
     */
    public function getPendingOrderCount(): int
    {
        return $this->query()
            ->whereIn(Order::STATUS, OrderStatus::pendingStatuses())
            ->count();
    }

    /**
     * Find an order by ID including its products.
     *
     * @param string $id
     * @return Order
     */
    public function findByIdWithProducts(string $id): Order
    {
        return $this->model->with('products')->findOrFail($id);
    }
}
