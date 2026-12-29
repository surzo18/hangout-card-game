<?php

namespace App\Support\Enums;

/**
 * Enum DeviceTypeEnum
 *
 * Represents the category of device visiting the application.
 */
enum DeviceTypeEnum: string
{
    case MOBILE   = 'mobile';
    case TABLET   = 'tablet';
    case DESKTOP  = 'desktop';
    case BOT      = 'bot';
    case EMBEDDED = 'embedded';
    case OTHER    = 'other';

    /**
     * Human-readable label.
     */
    public function label(): string
    {
        return match ($this) {
            self::MOBILE   => 'Mobile',
            self::TABLET   => 'Tablet',
            self::DESKTOP  => 'Desktop',
            self::BOT      => 'Bot',
            self::EMBEDDED => 'Embedded',
            self::OTHER    => 'Other',
        };
    }

    /**
     * FontAwesome icon class.
     */
    public function icon(): string
    {
        return match ($this) {
            self::MOBILE   => 'fas fa-mobile-alt',
            self::TABLET   => 'fas fa-tablet-alt',
            self::DESKTOP  => 'fas fa-desktop',
            self::BOT      => 'fas fa-robot',
            self::EMBEDDED => 'fas fa-window-restore',
            self::OTHER    => 'fas fa-question-circle',
        };
    }

    /**
     * Bootstrap badge class.
     */
    public function badgeClass(): string
    {
        return match ($this) {
            self::MOBILE   => 'badge-primary',
            self::TABLET   => 'badge-info',
            self::DESKTOP  => 'badge-dark',
            self::BOT      => 'badge-secondary',
            self::EMBEDDED => 'badge-light',
            self::OTHER    => 'badge-warning',
        };
    }

    /**
     * Bootstrap text class.
     */
    public function textClass(): string
    {
        return match ($this) {
            self::MOBILE   => 'text-primary',
            self::TABLET   => 'text-info',
            self::DESKTOP  => 'text-dark',
            self::BOT      => 'text-secondary',
            self::EMBEDDED => 'text-muted',
            self::OTHER    => 'text-warning',
        };
    }

    /**
     * Return value => label pairs.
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
