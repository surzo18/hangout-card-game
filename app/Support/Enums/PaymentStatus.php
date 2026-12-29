<?php

namespace App\Support\Enums;

/**
 * Enum PaymentStatus
 *
 * Represents different payment statuses in the system.
 *
 * @method static self PENDING()
 * @method static self AUTHORIZED()
 * @method static self COMPLETED()
 * @method static self CANCELLED()
 * @method static self FAILED()
 * @method static self EXPIRED()
 * @method static self REFUNDED()
 * @method static self WAITING_REFUND()
 * @method static self DISPUTED()
 */
enum PaymentStatus: string
{
    case PENDING         = 'pending';
    case AUTHORIZED      = 'authorized';
    case COMPLETED       = 'completed';
    case CANCELLED       = 'cancelled';
    case FAILED          = 'failed';
    case EXPIRED         = 'expired';
    case REFUNDED        = 'refunded';
    case WAITING_REFUND  = 'waiting_refund';
    case DISPUTED        = 'disputed';

    /**
     * Get a human-readable label for the payment status.
     */
    public function label(): string
    {
        return match ($this) {
            self::PENDING         => 'Pending Payment',
            self::AUTHORIZED      => 'Authorized',
            self::COMPLETED       => 'Payment Completed',
            self::CANCELLED       => 'Payment Cancelled',
            self::FAILED          => 'Payment Failed',
            self::EXPIRED         => 'Payment Expired',
            self::REFUNDED        => 'Payment Refunded',
            self::WAITING_REFUND  => 'Awaiting Refund',
            self::DISPUTED        => 'Disputed Payment',
        };
    }

    /**
     * Get a short description of the status.
     */
    public function description(): string
    {
        return match ($this) {
            self::PENDING         => 'Awaiting payment confirmation.',
            self::AUTHORIZED      => 'Payment authorized but not yet captured.',
            self::COMPLETED       => 'Payment was received successfully.',
            self::CANCELLED       => 'Payment was cancelled by the user or system.',
            self::FAILED          => 'Payment failed during processing.',
            self::EXPIRED         => 'Payment link or session expired.',
            self::REFUNDED        => 'Payment was refunded after completion.',
            self::WAITING_REFUND  => 'Refund has been requested and is pending.',
            self::DISPUTED        => 'Payment is under dispute or chargeback investigation.',
        };
    }

    /**
     * Determine if the status is final (no further changes expected).
     */
    public function isFinal(): bool
    {
        return match ($this) {
            self::COMPLETED,
            self::CANCELLED,
            self::FAILED,
            self::EXPIRED,
            self::REFUNDED,
            self::WAITING_REFUND,
            self::DISPUTED => true,
            self::PENDING,
            self::AUTHORIZED => false,
        };
    }

    /**
     * Determine if the payment is considered successful.
     */
    public function isSuccessful(): bool
    {
        return in_array($this, [
            self::AUTHORIZED,
            self::COMPLETED,
            self::REFUNDED,
        ], true);
    }

    /**
     * Get icon class for this status (e.g. FontAwesome).
     */
    public function icon(): string
    {
        return match ($this) {
            self::PENDING         => 'fas fa-hourglass-half',
            self::AUTHORIZED      => 'fas fa-shield-check',
            self::COMPLETED       => 'fas fa-check-circle',
            self::CANCELLED       => 'fas fa-times-circle',
            self::FAILED          => 'fas fa-exclamation-triangle',
            self::EXPIRED         => 'fas fa-clock',
            self::REFUNDED        => 'fas fa-undo-alt',
            self::WAITING_REFUND  => 'fas fa-hourglass-start',
            self::DISPUTED        => 'fas fa-gavel',
        };
    }

    /**
     * Get Bootstrap badge class for styling.
     */
    public function badgeClass(): string
    {
        return match ($this) {
            self::PENDING         => 'badge-warning',
            self::AUTHORIZED      => 'badge-primary',
            self::COMPLETED       => 'badge-success',
            self::CANCELLED       => 'badge-danger',
            self::FAILED          => 'badge-dark',
            self::EXPIRED         => 'badge-secondary',
            self::REFUNDED        => 'badge-info',
            self::WAITING_REFUND  => 'badge-info',
            self::DISPUTED        => 'badge-danger',
        };
    }

    /**
     * Get array of value => label for all statuses.
     *
     * @return array<string, string>
     */
    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn(self $status) => [$status->value => $status->label()])
            ->toArray();
    }
}
