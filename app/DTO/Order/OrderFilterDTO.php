<?php

namespace App\DTO\Order;

class OrderFilterDTO
{
    public ?string $status;
    public ?string $email;
    public ?string $name;
    public ?string $orderNumber;
    public ?int $perPage;

    /**
     * OrderFilterDTO constructor.
     *
     * @param string|null $status
     * @param string|null $email
     * @param string|null $name
     * @param string|null $orderNumber
     * @param int|null $perPage
     */
    public function __construct(?string $status, ?string $email, ?string $name, ?string $orderNumber, ?int $perPage = 20)
    {
        $this->status = $status;
        $this->email = $email;
        $this->name = $name;
        $this->orderNumber = $orderNumber;
        $this->perPage = $perPage;
    }

    /**
     * Create an OrderFilterDTO from an array.
     *
     * @param array $filters
     * @return self
     */
    public static function fromArray(array $filters): self
    {
        return new self(
            $filters['status'] ?? null,
            $filters['email'] ?? null,
            $filters['name'] ?? null,
            $filters['order_number'] ?? null,
            $filters['per_page'] ?? 20
        );
    }
}
