<?php

namespace App\Support\Enums;

/**
 * Enum ToastType
 *
 * Defines available types of toast messages.
 *
 * @method static self SUCCESS()
 * @method static self ERROR()
 * @method static self INFO()
 * @method static self WARNING()
 */
enum ToastType: string
{
    case SUCCESS = 'success';
    case ERROR   = 'error';
    case INFO    = 'info';
    case WARNING = 'warning';

    /**
     * Get human-readable label.
     *
     * @return string
     */
    public function label(): string
    {
        return match ($this) {
            self::SUCCESS => 'Success',
            self::ERROR   => 'Error',
            self::INFO    => 'Information',
            self::WARNING => 'Warning',
        };
    }

    /**
     * Get icon class name (e.g. for FontAwesome).
     *
     * @return string
     */
    public function icon(): string
    {
        return match ($this) {
            self::SUCCESS => 'fas fa-check-circle',
            self::ERROR   => 'fas fa-exclamation-circle',
            self::INFO    => 'fas fa-info-circle',
            self::WARNING => 'fas fa-exclamation-triangle',
        };
    }

    /**
     * Get default CSS class name for toast styling.
     *
     * @return string
     */
    public function cssClass(): string
    {
        return match ($this) {
            self::SUCCESS => 'toast-success',
            self::ERROR   => 'toast-error',
            self::INFO    => 'toast-info',
            self::WARNING => 'toast-warning',
        };
    }
}
