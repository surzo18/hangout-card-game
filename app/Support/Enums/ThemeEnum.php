<?php

namespace App\Support\Enums;

/**
 * Enum ThemeEnum
 *
 * Represents available UI themes in the system.
 *
 * @method static self DEFAULT()
 * @method static self DARK()
 * @method static self LIGHT()
 */
enum ThemeEnum: string
{
    case DEFAULT = 'theme-default';
    case DARK = 'theme-dark';
    case LIGHT = 'theme-light';

    /**
     * Get a human-readable label for the theme.
     *
     * @return string
     */
    public function label(): string
    {
        return match ($this) {
            self::DEFAULT => 'Default Theme',
            self::DARK    => 'Dark Theme',
            self::LIGHT   => 'Light Theme',
        };
    }

    /**
     * Get all available theme options as value => label array.
     *
     * @return array<string, string>
     */
    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn(self $theme) => [$theme->value => $theme->label()])
            ->toArray();
    }
}
