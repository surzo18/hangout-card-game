<?php

namespace App\Support\Enums;

/**
 * Enum PaymentMethod
 *
 * Represents available payment methods.
 */
enum PaymentMethod: string
{
    case CARD = 'card';
    case CASH_ON_DELIVERY = 'cash_on_delivery';

    /**
     * Get label for payment method.
     */
    public function label(): string
    {
        return match ($this) {
            self::CARD => __('payment_methods.card'),
            self::CASH_ON_DELIVERY => __('payment_methods.cash_on_delivery'),
        };
    }

    /**
     * Get icon class name.
     */
    public function icon(): string
    {
        return match ($this) {
            self::CARD => 'fas fa-credit-card',
            self::CASH_ON_DELIVERY => 'fas fa-money-bill-wave',
        };
    }

    /**
     * Get value => label map.
     *
     * @return array<string,string>
     */
    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn(self $m) => [$m->value => $m->label()])
            ->toArray();
    }
}
