<?php

namespace App\DTO\Order;

use App\DTO\BaseDTO;
use App\Models\Order\Order;

/**
 * Class OrderMetaDTO
 *
 * Represents minimal metadata related to an order, primarily used for identification and tracking purposes.
 *
 * @package App\DataTransferObjects\OrderDTO
 */
class OrderMetaDTO extends BaseDTO
{
    /**
     * The unique identifier of the order (typically a UUID).
     *
     * @var string
     */
    public string $id;

    /**
     * The email address associated with the order.
     *
     * @var string
     */
    public string $email;

    /**
     * @var bool
     */
    public bool $agreeTerms;

    /**
     * @var bool
     */
    public bool $confirmAge;

    /**
     * @var bool
     */
    public bool $subscribeNewsletter;

    /**
     * OrderMetaDTO constructor.
     *
     * @param string $id The unique ID of the order.
     * @param string $email The customer's email address.
     */
    public function __construct(
        string $id,
        string $email,
        bool   $agreeTerms,
        bool   $confirmAge,
        bool   $subscribeNewsletter,
    )
    {
        $this->id = $id;
        $this->email = $email;
        $this->agreeTerms = $agreeTerms;
        $this->confirmAge = $confirmAge;
        $this->subscribeNewsletter = $subscribeNewsletter;
    }

    /**
     * Create a new OrderMetaDTO instance from an associative array.
     *
     * @param array{id: string, email: string} $data The data to populate the DTO.
     * @return static
     */
    public static function fromArray(array $data): static
    {
        return new static(
            $data['id'],
            $data['email'],
            (bool)($data['agree_terms'] ?? false),
            (bool)($data['confirm_age'] ?? false),
            (bool)($data['subscribe_newsletter'] ?? false),
        );
    }


    /**
     * Convert the DTO instance to an associative array.
     *
     * @return array{id: string, email: string} The DTO as an array.
     */
    public function toArray(): array
    {
        return [
            ORDER::ID => $this->id,
            ORDER::EMAIL => $this->email,
            ORDER::AGREE_TERMS => $this->agreeTerms,
            ORDER::CONFIRM_AGE => $this->confirmAge,
            ORDER::SUBSCRIBE_NEWSLETTER => $this->subscribeNewsletter,
        ];
    }
}
