<?php

namespace App\Support\Enums;

/**
 * Enum VisualStyle
 *
 * Commonly used CSS classes for UI purposes (Bootstrap-based).
 *
 * @method static self BG_DANGER()
 * @method static self BG_WARNING()
 * @method static self BG_SUCCESS()
 * @method static self BG_INFO()
 * @method static self BG_SECONDARY()
 * @method static self BG_LIGHT()
 * @method static self TEXT_SUCCESS()
 * @method static self TEXT_DANGER()
 * @method static self TEXT_WARNING()
 * @method static self TEXT_INFO()
 * @method static self TEXT_MUTED()
 * @method static self BADGE_WARNING()
 * @method static self BADGE_PRIMARY()
 * @method static self BADGE_SUCCESS()
 * @method static self BADGE_DANGER()
 * @method static self BADGE_INFO()
 * @method static self ALERT_SUCCESS()
 * @method static self ALERT_INFO()
 * @method static self ALERT_WARNING()
 * @method static self ALERT_DANGER()
 */
enum VisualStyle: string
{
    // Background classes
    case BG_DANGER     = 'bg-danger';
    case BG_WARNING    = 'bg-warning';
    case BG_SUCCESS    = 'bg-success';
    case BG_INFO       = 'bg-info';
    case BG_SECONDARY  = 'bg-secondary';
    case BG_LIGHT      = 'bg-light';

    // Text color classes
    case TEXT_SUCCESS  = 'text-success';
    case TEXT_DANGER   = 'text-danger';
    case TEXT_WARNING  = 'text-warning';
    case TEXT_INFO     = 'text-info';
    case TEXT_MUTED    = 'text-muted';

    // Badge classes
    case BADGE_WARNING = 'badge-warning';
    case BADGE_PRIMARY = 'badge-primary';
    case BADGE_SUCCESS = 'badge-success';
    case BADGE_DANGER  = 'badge-danger';
    case BADGE_INFO    = 'badge-info';

    // Alert classes
    case ALERT_SUCCESS = 'alert-success';
    case ALERT_INFO    = 'alert-info';
    case ALERT_WARNING = 'alert-warning';
    case ALERT_DANGER  = 'alert-danger';

    /**
     * Human-readable label for display.
     */
    public function label(): string
    {
        return str_replace('-', ' ', ucfirst($this->value));
    }

    /**
     * Class category/type.
     */
    public function category(): string
    {
        return match (true) {
            str_starts_with($this->value, 'bg-')     => 'background',
            str_starts_with($this->value, 'text-')   => 'text',
            str_starts_with($this->value, 'badge-')  => 'badge',
            str_starts_with($this->value, 'alert-')  => 'alert',
            default => 'other',
        };
    }

    public function isBackgroundClass(): bool
    {
        return $this->category() === 'background';
    }

    public function isTextClass(): bool
    {
        return $this->category() === 'text';
    }

    public function isBadgeClass(): bool
    {
        return $this->category() === 'badge';
    }

    public function isAlertClass(): bool
    {
        return $this->category() === 'alert';
    }

    /**
     * Return array of all class values.
     *
     * @return array<string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * Return options grouped by category.
     *
     * @return array<string, array<string, string>>
     */
    public static function optionsByType(): array
    {
        return collect(self::cases())
            ->groupBy(fn(self $case) => $case->category())
            ->map(fn($group) => $group->mapWithKeys(fn(self $c) => [$c->value => $c->label()]))
            ->toArray();
    }

    /**
     * Flat options for select (value => label).
     *
     * @return array<string, string>
     */
    public static function flatOptions(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn(self $c) => [$c->value => $c->label()])
            ->toArray();
    }
}
