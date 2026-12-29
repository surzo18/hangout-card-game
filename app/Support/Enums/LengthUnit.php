<?php

namespace App\Support\Enums;

/**
 * Enum LengthUnit
 *
 * Supported length units (metric and imperial).
 *
 * @method static self MILLIMETER()
 * @method static self CENTIMETER()
 * @method static self METER()
 * @method static self KILOMETER()
 * @method static self INCH()
 * @method static self FOOT()
 * @method static self YARD()
 * @method static self MILE()
 */
enum LengthUnit: string
{
    case MILLIMETER = 'mm';
    case CENTIMETER = 'cm';
    case METER      = 'm';
    case KILOMETER  = 'km';

    case INCH  = 'in';
    case FOOT  = 'ft';
    case YARD  = 'yd';
    case MILE  = 'mi';

    /**
     * Get human-readable label.
     */
    public function label(): string
    {
        return match ($this) {
            self::MILLIMETER => 'Millimeter',
            self::CENTIMETER => 'Centimeter',
            self::METER      => 'Meter',
            self::KILOMETER  => 'Kilometer',
            self::INCH       => 'Inch',
            self::FOOT       => 'Foot',
            self::YARD       => 'Yard',
            self::MILE       => 'Mile',
        };
    }

    /**
     * Get symbol (same as value).
     */
    public function symbol(): string
    {
        return $this->value;
    }

    /**
     * Determine if unit is metric.
     */
    public function isMetric(): bool
    {
        return in_array($this, [
            self::MILLIMETER,
            self::CENTIMETER,
            self::METER,
            self::KILOMETER,
        ], true);
    }

    /**
     * Determine if unit is imperial.
     */
    public function isImperial(): bool
    {
        return in_array($this, [
            self::INCH,
            self::FOOT,
            self::YARD,
            self::MILE,
        ], true);
    }

    /**
     * Conversion factor to meters.
     *
     * @return float
     */
    public function toMetersFactor(): float
    {
        return match ($this) {
            self::MILLIMETER => 0.001,
            self::CENTIMETER => 0.01,
            self::METER      => 1.0,
            self::KILOMETER  => 1000.0,
            self::INCH       => 0.0254,
            self::FOOT       => 0.3048,
            self::YARD       => 0.9144,
            self::MILE       => 1609.344,
        };
    }

    /**
     * @return array<string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn(self $unit) => [$unit->value => $unit->label()])
            ->toArray();
    }
}
