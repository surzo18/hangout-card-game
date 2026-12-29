<?php

namespace App\DTO\Order;

use App\DTO\BaseDTO;
use App\Models\OrderProduct\OrderProduct;
use App\Models\Product\Product;

/**
 * Class OrderItemDTO
 *
 * Represents a single product item in an order,
 * containing the product ID and the quantity ordered.
 */
class OrderItemDTO extends BaseDTO
{
    public string $id;
    public int $quantity;

    /**
     * OrderItemDTO constructor.
     *
     * @param string $id The ULID product ID
     * @param int $quantity The quantity of the product ordered
     */
    public function __construct(string $id, int $quantity)
    {
        $this->id = $id;
        $this->quantity = $quantity;
    }

    /**
     * Create a new instance from an array.
     *
     * @param array{id: string|int, quantity: string|int} $data
     * @return static
     */
    public static function fromArray(array $data): static
    {
        return new static(
            (string) $data['id'],
            (int) $data['quantity'],
        );
    }

    /**
     * Convert the DTO to an associative array.
     *
     * @return array{id: string, quantity: int}
     */
    public function toArray(): array
    {
        return [
            PRODUCT::ID => $this->id,
            OrderProduct::QUANTITY => $this->quantity,
        ];
    }
}
