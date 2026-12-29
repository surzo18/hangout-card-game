<?php

namespace App\Support\Enums;

/**
 * Enum FlashType
 *
 * Represents the category/type of flash message.
 *
 * @method static self SUCCESS()
 * @method static self ERROR()
 * @method static self WARNING()
 * @method static self INFO()
 */
enum FlashType: string
{
    case SUCCESS = 'success';
    case ERROR   = 'error';
    case WARNING = 'warning';
    case INFO    = 'info';

    /**
     * Human-readable label.
     */
    public function label(): string
    {
        return match ($this) {
            self::SUCCESS => 'Success',
            self::ERROR   => 'Error',
            self::WARNING => 'Warning',
            self::INFO    => 'Info',
        };
    }

    /**
     * FontAwesome icon class.
     */
    public function icon(): string
    {
        return match ($this) {
            self::SUCCESS => 'fas fa-check-circle',
            self::ERROR   => 'fas fa-times-circle',
            self::WARNING => 'fas fa-exclamation-triangle',
            self::INFO    => 'fas fa-info-circle',
        };
    }

    /**
     * Bootstrap badge class.
     */
    public function badgeClass(): string
    {
        return match ($this) {
            self::SUCCESS => 'badge-success',
            self::ERROR   => 'badge-danger',
            self::WARNING => 'badge-warning',
            self::INFO    => 'badge-info',
        };
    }

    /**
     * Bootstrap text color class.
     */
    public function textClass(): string
    {
        return match ($this) {
            self::SUCCESS => 'text-success',
            self::ERROR   => 'text-danger',
            self::WARNING => 'text-warning',
            self::INFO    => 'text-info',
        };
    }

    /**
     * Convert to session key (e.g. for ->with()).
     */
    public function key(): string
    {
        return $this->value;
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
