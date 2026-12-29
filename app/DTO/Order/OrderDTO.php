<?php

namespace App\DTO\Order;

use App\DTO\BaseDTO;
use App\Models\Order\Order;

/**
 * Class OrderDetailsDTO
 *
 * Combines customer metadata, shipping information, and product items for a single order.
 */
class OrderDTO extends BaseDTO
{
    public OrderMetaDTO $meta;
    public OrderShippingDTO $shipping;

    /** @var OrderItemDTO[] */
    public array $products;

    /**
     * OrderDTO constructor.
     *
     * @param OrderMetaDTO $meta
     * @param OrderShippingDTO $shipping
     * @param OrderItemDTO[] $products
     */
    public function __construct(OrderMetaDTO $meta, OrderShippingDTO $shipping, array $products)
    {
        $this->meta = $meta;
        $this->shipping = $shipping;
        $this->products = $products;
    }

    /**
     * Build DTO from array data.
     *
     * @param array $data
     * @return static
     */
    public static function fromArray(array $data): static
    {
        return new static(
            OrderMetaDTO::fromArray([
                Order::ID => $data['id'],
                Order::EMAIL => $data['email'],
                Order::AGREE_TERMS => $data['agree_terms'] ?? false,
                Order::CONFIRM_AGE => $data['confirm_age'] ?? false,
                Order::SUBSCRIBE_NEWSLETTER => $data['subscribe_newsletter'] ?? false,
            ]),
            OrderShippingDTO::fromArray([
                Order::FIRSTNAME => $data['firstname'] ?? null,
                Order::SURNAME => $data['surname'] ?? null,
                Order::PHONE => $data['phone'] ?? null,
                Order::STREET => $data['street'] ?? null,
                Order::HOUSE_NUMBER => $data['house_number'] ?? null,
                Order::CITY => $data['city'] ?? null,
                Order::POSTAL_CODE => $data['postal_code'] ?? null,
                Order::COUNTRY => $data['country'] ?? null,
                Order::SHIPPING_TYPE => $data['shipping_type'] ?? null,
                Order::ZBOX_ID => $data['zbox_id'] ?? null,
                Order::ZBOX_NAME => $data['zbox_name'] ?? null,
            ]),
            collect($data['products'] ?? [])
                ->map(fn($p) => OrderItemDTO::fromArray($p))
                ->all()
        );
    }

    /**
     * Convert to flat array.
     *
     * @return array
     */
    public function toArray(): array
    {
        return array_merge(
            ['meta' => $this->meta->toArray()],
            ['shipping' => $this->shipping->toArray()],
            ['products' => array_map(fn($p) => $p->toArray(), $this->products)]
        );
    }
}
