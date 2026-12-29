<?php

namespace App\Support\Enums;

/**
 * Enum ShippingMethod
 *
 * Defines the types of delivery available for orders.
 */
enum ShippingMethod: string
{
    case PACKETA_HOME_DELIVERY = 'packeta_home_delivery';
    case PACKETA_PICKUP_POINT = 'packeta_pickup_point';
    case PACKETA_CASH_ON_DELIVERY = 'packeta_cash_on_delivery';

    case STORE_PICKUP = 'store_pickup';               // Pickup from physical store
    case POST_OFFICE_PICKUP = 'post_office_pickup';   // Pickup from post office
    case LOCKER_PICKUP = 'locker_pickup';             // Pickup from generic parcel locker
    case COURIER = 'courier';                         // Delivery via courier (not necessarily home)
    case DROPOFF_POINT = 'dropoff_point';             // Pickup from partner pickup point (e.g. GLS, Packeta)

    /**
     * Get all available delivery options as an associative array.
     *
     * @return array<string, string>
     */
    public static function options(): array
    {
        return collect(self::cases())->mapWithKeys(
            fn(self $type) => [$type->value => $type->label()]
        )->toArray();
    }

    /**
     * Get a human-readable label for each delivery type.
     *
     * @return string
     */
    public function label(): string
    {
        return match ($this) {
            self::PACKETA_HOME_DELIVERY => __('Packeta Home Delivery'),
            self::PACKETA_PICKUP_POINT => __('Packeta Pickup Point'),
            self::PACKETA_CASH_ON_DELIVERY => __('Packeta Cash on Delivery'),
            self::STORE_PICKUP        => trans('Store Pickup'),
            self::POST_OFFICE_PICKUP  => trans('Post Office Pickup'),
            self::LOCKER_PICKUP       => trans('Parcel Locker Pickup'),
            self::COURIER             => trans('Courier Delivery'),
            self::DROPOFF_POINT       => trans('Pickup Point'),
        };
    }

    /**
     * FontAwesome icon for each delivery type.
     *
     * @return string
     */
    public function icon(): string
    {
        return match ($this) {
            self::PACKETA_HOME_DELIVERY       => 'fas fa-truck',
            self::PACKETA_PICKUP_POINT         => 'fas fa-cube',
            self::PACKETA_CASH_ON_DELIVERY     => 'fas fa-money-bill-wave',
            self::STORE_PICKUP        => 'fas fa-store',
            self::POST_OFFICE_PICKUP  => 'fas fa-envelope-open-text',
            self::LOCKER_PICKUP       => 'fas fa-lock',
            self::COURIER             => 'fas fa-shipping-fast',
            self::DROPOFF_POINT       => 'fas fa-map-marker-alt',
        };
    }

    /**
     * Whether this delivery type is a pickup.
     *
     * @return bool
     */
    public function isPickup(): bool
    {
        return in_array($this, [
            self::PACKETA_PICKUP_POINT,
            self::STORE_PICKUP,
            self::POST_OFFICE_PICKUP,
            self::LOCKER_PICKUP,
            self::DROPOFF_POINT,
        ], true);
    }

    /**
     * Determines the default sort order for displaying shipping methods.
     *
     * This helps ensure consistent presentation order (e.g. pickup first, then delivery).
     * Lower numbers appear higher in lists.
     *
     * @return int Sort priority
     */
    public function sortOrder(): int
    {
        return match ($this) {
            self::PACKETA_PICKUP_POINT => 1,
            self::PACKETA_HOME_DELIVERY => 2,
            self::COURIER => 3,
            self::STORE_PICKUP => 5,
            self::LOCKER_PICKUP => 6,
            self::POST_OFFICE_PICKUP => 7,
            default => 99,
        };
    }

    /**
     * Whether this delivery method uses an external provider (e.g. Packeta, GLS).
     *
     * @return bool
     */
    public function isExternal(): bool
    {
        return in_array($this, [
            self::PACKETA_HOME_DELIVERY,
            self::PACKETA_PICKUP_POINT,
            self::PACKETA_CASH_ON_DELIVERY,
            self::DROPOFF_POINT,
        ], true);
    }
}
