<?php

namespace App\Support\Enums;

/**
 * Enum SettingType
 *
 * Represents supported types for setting values.
 *
 * @method static self STRING()
 * @method static self INT()
 * @method static self BOOL()
 * @method static self FLOAT()
 * @method static self JSON()
 */
enum SettingType: string
{
    case STRING = 'string';
    case INT    = 'int';
    case BOOL   = 'bool';
    case FLOAT  = 'float';
    case JSON   = 'json';

    /**
     * Return all possible values.
     *
     * @return array<string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * Get human-readable label.
     *
     * @return string
     */
    public function label(): string
    {
        return match ($this) {
            self::STRING => 'Text',
            self::INT    => 'Integer',
            self::BOOL   => 'Boolean',
            self::FLOAT  => 'Float',
            self::JSON   => 'JSON',
        };
    }

    /**
     * Get description for admin or documentation.
     *
     * @return string
     */
    public function description(): string
    {
        return match ($this) {
            self::STRING => 'Plain text value',
            self::INT    => 'Whole number value',
            self::BOOL   => 'True/false logic value',
            self::FLOAT  => 'Decimal number value',
            self::JSON   => 'Structured JSON object or array',
        };
    }

    /**
     * Check if this type can be used in Laravel's native $casts array.
     *
     * @return bool
     */
    public function isCastableInLaravel(): bool
    {
        return in_array($this, [
            self::STRING,
            self::INT,
            self::BOOL,
            self::FLOAT,
        ], true);
    }
}
