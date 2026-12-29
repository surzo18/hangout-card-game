<?php

namespace App\Support\Enums;

/**
 * Enum WeightUnit
 *
 * Supported units of weight measurement.
 *
 * @method static self MICROGRAM()
 * @method static self MILLIGRAM()
 * @method static self GRAM()
 * @method static self KILOGRAM()
 * @method static self TON()
 * @method static self OUNCE()
 * @method static self POUND()
 */
enum WeightUnit: string
{
    case MICROGRAM = 'µg';
    case MILLIGRAM = 'mg';
    case GRAM      = 'g';
    case KILOGRAM  = 'kg';
    case TON       = 't';
    case OUNCE     = 'oz';
    case POUND     = 'lb';

    /**
     * Get all available unit values.
     *
     * @return array<string> List of all unit symbols, e.g. ['g', 'kg', 'lb']
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * Get human-readable label for each unit.
     *
     * @return string
     */
    public function label(): string
    {
        return match ($this) {
            self::MICROGRAM => 'Micrograms',
            self::MILLIGRAM => 'Milligrams',
            self::GRAM      => 'Grams',
            self::KILOGRAM  => 'Kilograms',
            self::TON       => 'Metric Tons',
            self::OUNCE     => 'Ounces',
            self::POUND     => 'Pounds',
        };
    }

    /**
     * Returns whether this unit is metric (vs. imperial).
     *
     * @return bool
     */
    public function isMetric(): bool
    {
        return match ($this) {
            self::MICROGRAM,
            self::MILLIGRAM,
            self::GRAM,
            self::KILOGRAM,
            self::TON => true,
            self::OUNCE,
            self::POUND => false,
        };
    }
}
