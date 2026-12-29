<?php

namespace App\Support\Enums;

/**
 * Enum AddressType
 *
 * Defines the types of addresses used in the system.
 *
 * @method static self BILLING()
 * @method static self SHIPPING()
 * @method static self COMPANY()
 * @method static self WAREHOUSE()
 * @method static self RETURN()
 * @method static self PICKUP()
 * @method static self LEGAL()
 * @method static self CONTACT()
 */
enum AddressType: string
{
    case BILLING   = 'billing';
    case SHIPPING  = 'shipping';
    case COMPANY   = 'company';
    case WAREHOUSE = 'warehouse';
    case RETURN    = 'return';
    case PICKUP    = 'pickup';
    case LEGAL     = 'legal';
    case CONTACT   = 'contact';

    /**
     * Translated label for display.
     */
    public function label(): string
    {
        $key = 'address.type.' . $this->value;
        $fallback = str_replace('_', ' ', ucfirst($this->value));

        return __($key) !== $key ? __($key) : $fallback;
    }

    /**
     * FontAwesome icon (optional).
     */
    public function icon(): string
    {
        return match ($this) {
            self::BILLING   => 'fas fa-file-invoice-dollar',
            self::SHIPPING  => 'fas fa-truck',
            self::COMPANY   => 'fas fa-building',
            self::WAREHOUSE => 'fas fa-warehouse',
            self::RETURN    => 'fas fa-undo-alt',
            self::PICKUP    => 'fas fa-store',
            self::LEGAL     => 'fas fa-scale-balanced',
            self::CONTACT   => 'fas fa-id-card',
        };
    }

    /**
     * Basic helpers for most used types.
     */
    public function isBilling(): bool
    {
        return $this === self::BILLING;
    }

    public function isShipping(): bool
    {
        return $this === self::SHIPPING;
    }

    /**
     * Get options for select fields.
     *
     * @return array<string, string>
     */
    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn(self $type) => [$type->value => $type->label()])
            ->toArray();
    }
}
