<?php

namespace App\Support\Enums;

/**
 * Enum OrderStatus
 *
 * Represents all possible statuses of an order.
 *
 * @method static self DRAFT()
 * @method static self CREATED()
 * @method static self AWAITING_PAYMENT()
 * @method static self PENDING()
 * @method static self PROCESSING()
 * @method static self SHIPPED()
 * @method static self COMPLETED()
 * @method static self ON_HOLD()
 * @method static self CANCELLED()
 * @method static self FAILED()
 * @method static self REFUNDED()
 * @method static self RETURNED()
 * @method static self DISPUTED()
 * @method static self EXPIRED()
 * @method static self DELAYED()
 * @method static self PREORDERED()
 */
enum OrderStatus: string
{
    case DRAFT            = 'draft';
    case CREATED          = 'created';
    case AWAITING_PAYMENT = 'awaiting_payment';
    case PENDING          = 'pending';
    case PROCESSING       = 'processing';
    case SHIPPED          = 'shipped';
    case COMPLETED        = 'completed';
    case ON_HOLD          = 'on_hold';
    case CANCELLED        = 'cancelled';
    case FAILED           = 'failed';
    case REFUNDED         = 'refunded';
    case RETURNED         = 'returned';
    case DISPUTED         = 'disputed';
    case EXPIRED          = 'expired';
    case DELAYED          = 'delayed';
    case PREORDERED       = 'preordered';

    /**
     * Get human-readable label.
     */
    public function label(): string
    {
        return str_replace('_', ' ', ucfirst($this->value));
    }

    /**
     * Get Bootstrap badge class.
     */
    public function badgeClass(): string
    {
        return match ($this) {
            self::DRAFT            => 'badge-light',
            self::CREATED          => 'badge-secondary',
            self::AWAITING_PAYMENT => 'badge-light',
            self::PENDING          => 'badge-warning',
            self::PROCESSING       => 'badge-primary',
            self::SHIPPED          => 'badge-info',
            self::COMPLETED        => 'badge-success',
            self::ON_HOLD          => 'badge-dark',
            self::CANCELLED,
            self::FAILED           => 'badge-danger',
            self::REFUNDED         => 'badge-light',
            self::RETURNED         => 'badge-warning',
            self::DISPUTED         => 'badge-dark',
            self::EXPIRED          => 'badge-secondary',
            self::DELAYED          => 'badge-warning',
            self::PREORDERED       => 'badge-secondary',
        };
    }

    /**
     * Get text color class.
     */
    public function textClass(): string
    {
        return match ($this) {
            self::COMPLETED => 'text-success',
            self::CANCELLED,
            self::FAILED,
            self::REFUNDED,
            self::DISPUTED => 'text-danger',
            self::ON_HOLD,
            self::RETURNED,
            self::DELAYED => 'text-warning',
            default => '',
        };
    }

    /**
     * Get FontAwesome icon for each status.
     */
    public function icon(): string
    {
        return match ($this) {
            self::DRAFT            => 'fas fa-pencil-alt',
            self::CREATED          => 'fas fa-file-alt',
            self::AWAITING_PAYMENT => 'fas fa-clock',
            self::PENDING          => 'fas fa-hourglass-half',
            self::PROCESSING       => 'fas fa-cogs',
            self::SHIPPED          => 'fas fa-truck',
            self::COMPLETED        => 'fas fa-check-circle',
            self::ON_HOLD          => 'fas fa-pause-circle',
            self::CANCELLED        => 'fas fa-times-circle',
            self::FAILED           => 'fas fa-exclamation-triangle',
            self::REFUNDED         => 'fas fa-undo-alt',
            self::RETURNED         => 'fas fa-box-open',
            self::DISPUTED         => 'fas fa-gavel',
            self::EXPIRED          => 'fas fa-calendar-times',
            self::DELAYED          => 'fas fa-shipping-fast',
            self::PREORDERED       => 'fas fa-calendar-plus',
        };
    }

    /**
     * Get all options (value => label) for select inputs.
     */
    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn(self $status) => [$status->value => $status->label()])
            ->toArray();
    }

    /**
     * Determine if order is considered paid.
     */
    public function isPaid(): bool
    {
        return in_array($this, [
            self::PROCESSING,
            self::SHIPPED,
            self::COMPLETED,
            self::REFUNDED,
            self::RETURNED,
            self::DISPUTED,
        ], true);
    }

    /**
     * Determine if order is in final/closed state.
     */
    public function isFinal(): bool
    {
        return in_array($this, [
            self::COMPLETED,
            self::CANCELLED,
            self::FAILED,
            self::REFUNDED,
            self::RETURNED,
            self::DISPUTED,
            self::EXPIRED,
        ], true);
    }

    /**
     * Determine if order is in a pending-like state.
     */
    public function isPending(): bool
    {
        return in_array($this, [
            self::CREATED,
            self::AWAITING_PAYMENT,
            self::PENDING,
            self::PREORDERED,
            self::DELAYED,
            self::ON_HOLD,
        ], true);
    }

    /**
     * Get all statuses considered as pending.
     *
     * @return array<string>
     */
    public static function pendingStatuses(): array
    {
        return [
            self::CREATED->value,
            self::AWAITING_PAYMENT->value,
            self::PENDING->value,
            self::PREORDERED->value,
            self::DELAYED->value,
            self::ON_HOLD->value,
        ];
    }

    // In OrderStatus.php

    /**
     * Get allowed transitions from current status.
     *
     * @return OrderStatus[]
     */
    public function allowedTransitions(): array
    {
        return match ($this) {
            self::CREATED     => [self::CANCELLED],
            self::PENDING     => [self::PROCESSING, self::CANCELLED],
            self::PROCESSING  => [self::SHIPPED, self::CANCELLED],
            self::SHIPPED     => [self::COMPLETED],
            self::COMPLETED   => [self::PENDING, self::PROCESSING, self::SHIPPED],
            self::CANCELLED   => [self::PENDING, self::PROCESSING, self::SHIPPED],
            default           => [],
        };
    }

    /**
     * Get available action metadata for this status.
     *
     * @return array|null
     */
    public function action(): ?array
    {
        return match ($this) {
            self::PENDING => [
                'icon' => 'fas fa-hourglass-half',
                'class' => 'btn-warning',
                'text' => 'Confirm Receipt',
                'title' => 'Objednávka bola vytvorená a zaplatená. Teraz čaká na potvrdenie z našej strany, že sme objednávku prijali.',
            ],
            self::PROCESSING => [
                'icon' => 'fas fa-cogs',
                'class' => 'btn-primary',
                'text' => 'Start Processing',
                'title' => 'Objednávka je potvrdená a začína sa spracovávať',
            ],
            self::SHIPPED => [
                'icon' => 'fas fa-truck',
                'class' => 'btn-info',
                'text' => 'Mark as Shipped',
                'title' => 'Objednávka bude odoslaná zákazníkovi',
            ],
            self::COMPLETED => [
                'icon' => 'fas fa-check',
                'class' => 'btn-success',
                'text' => 'Complete Order',
                'title' => 'Objednávka bude úspešne dokončená',
            ],
            self::CANCELLED => [
                'icon' => 'fas fa-times',
                'class' => 'btn-danger',
                'text' => 'Cancel Order',
                'title' => 'Objednávka bude zrušená',
            ],
            default => null,
        };
    }

    /**
     * Return status color class for history badge.
     */
    public function statusColor(): string
    {
        return match ($this) {
            self::CREATED     => 'bg-secondary text-dark',
            self::PENDING     => 'bg-light text-dark',
            self::PROCESSING  => 'bg-warning text-white',
            self::SHIPPED     => 'bg-info text-white',
            self::COMPLETED   => 'bg-success text-white',
            self::CANCELLED   => 'bg-danger text-white',
            default           => 'bg-light text-dark',
        };
    }
}
