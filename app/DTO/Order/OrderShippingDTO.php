<?php

namespace App\DTO\Order;

use App\DTO\BaseDTO;
use App\Models\Order\Order;
use App\Support\Enums\ShippingMethod;

/**
 * Class OrderShippingDTO
 *
 * Represents the shipping details of an order, including recipient name, contact,
 * address information, shipping type, and optional Z-BOX (pickup point) data.
 *
 * @package App\DataTransferObjects\OrderDTO
 */
class OrderShippingDTO extends BaseDTO
{
    /**
     * The recipient's first name.
     *
     * @var string
     */
    public string $firstname;

    /**
     * The recipient's last name.
     *
     * @var string
     */
    public string $surname;

    /**
     * The recipient's phone number.
     *
     * @var string
     */
    public string $phone;

    /**
     * The street name of the shipping address.
     *
     * @var string|null
     */
    public ?string $street;

    /**
     * The house or building number.
     *
     * @var string|null
     */
    public ?string $houseNumber;

    /**
     * The city of the shipping address.
     *
     * @var string|null
     */
    public ?string $city;

    /**
     * The postal code of the shipping address.
     *
     * @var string|null
     */
    public ?string $postalCode;

    /**
     * The country of the shipping address.
     *
     * @var string|null
     */
    public ?string $country;

    /**
     * The type of shipping method selected.
     *
     * @var ShippingMethod
     */
    public ShippingMethod $shippingType;

    /**
     * The identifier of the selected Z-BOX (if applicable).
     *
     * @var string|null
     */
    public ?string $zboxId;

    /**
     * The display name of the selected Z-BOX (if applicable).
     *
     * @var string|null
     */
    public ?string $zboxName;

    /**
     * OrderShippingDTO constructor.
     *
     * @param string $firstname The recipient's first name.
     * @param string $surname The recipient's last name.
     * @param string $phone The recipient's phone number.
     * @param string|null $street Street name for shipping.
     * @param string|null $houseNumber House/building number.
     * @param string|null $city City for shipping.
     * @param string|null $postalCode Postal code.
     * @param string|null $country Country for shipping.
     * @param ShippingMethod $shippingType Shipping method type.
     * @param string|null $zboxId ID of selected Z-BOX (pickup point).
     * @param string|null $zboxName Name of selected Z-BOX (pickup point).
     */
    public function __construct(
        string         $firstname,
        string         $surname,
        string         $phone,
        ?string        $street,
        ?string        $houseNumber,
        ?string        $city,
        ?string        $postalCode,
        ?string        $country,
        ShippingMethod $shippingType,
        ?string        $zboxId = null,
        ?string        $zboxName = null,
    ) {
        $this->firstname = $firstname;
        $this->surname = $surname;
        $this->phone = $phone;
        $this->street = $street;
        $this->houseNumber = $houseNumber;
        $this->city = $city;
        $this->postalCode = $postalCode;
        $this->country = $country;
        $this->shippingType = $shippingType;
        $this->zboxId = $zboxId;
        $this->zboxName = $zboxName;
    }

    /**
     * Create a new OrderShippingDTO instance from an associative array.
     *
     * @param array{
     *     firstname: string,
     *     surname: string,
     *     phone: string,
     *     street?: string|null,
     *     house_number?: string|null,
     *     city?: string|null,
     *     postal_code?: string|null,
     *     country?: string|null,
     *     shipping_type: string,
     *     zbox_id?: string|null,
     *     zbox_name?: string|null
     * } $data The input data array.
     *
     * @return static
     */
    public static function fromArray(array $data): static
    {
        return new static(
            $data['firstname'],
            $data['surname'],
            $data['phone'],
            $data['street'] ?? null,
            $data['house_number'] ?? null,
            $data['city'] ?? null,
            $data['postal_code'] ?? null,
            $data['country'] ?? null,
            ShippingMethod::tryFrom($data['shipping_type']),
            $data['zbox_id'] ?? null,
            $data['zbox_name'] ?? null,
        );
    }

    /**
     * Convert the DTO to an associative array for storage or transport.
     *
     * @return array{
     *     name: string,
     *     surname: string,
     *     phone: string,
     *     street: string|null,
     *     house_number: string|null,
     *     city: string|null,
     *     postal_code: string|null,
     *     country: string|null,
     *     shipping_type: string,
     *     zbox_id: string|null,
     *     zbox_name: string|null
     * }
     */
    public function toArray(): array
    {
        return [
            ORDER::FIRSTNAME => $this->firstname,
            ORDER::SURNAME => $this->surname,
            ORDER::PHONE => $this->phone,
            ORDER::STREET => $this->street,
            ORDER::HOUSE_NUMBER => $this->houseNumber,
            ORDER::CITY => $this->city,
            ORDER::POSTAL_CODE => $this->postalCode,
            ORDER::COUNTRY => $this->country,
            ORDER::SHIPPING_TYPE => $this->shippingType->value,
            ORDER::ZBOX_ID => $this->zboxId,
            ORDER::ZBOX_NAME => $this->zboxName,
        ];
    }
}
