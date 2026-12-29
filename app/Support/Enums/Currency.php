<?php

namespace App\Support\Enums;

/**
 * Enum Currency
 *
 * Supported ISO currency codes.
 *
 * @method static self EUR()
 * @method static self USD()
 * @method static self GBP()
 * @method static self CZK()
 * @method static self PLN()
 * @method static self CHF()
 * @method static self JPY()
 * @method static self AUD()
 * @method static self CAD()
 */
enum Currency: string
{
    case EUR = 'EUR'; // Euro
    case USD = 'USD'; // US Dollar
    case GBP = 'GBP'; // British Pound
    case CZK = 'CZK'; // Czech Koruna
    case PLN = 'PLN'; // Polish Zloty
    case CHF = 'CHF'; // Swiss Franc
    case JPY = 'JPY'; // Japanese Yen
    case AUD = 'AUD'; // Australian Dollar
    case CAD = 'CAD'; // Canadian Dollar

    /**
     * Symbol representation for each currency.
     */
    public function symbol(): string
    {
        return match ($this) {
            self::EUR => '€',
            self::USD => '$',
            self::GBP => '£',
            self::CZK => 'Kč',
            self::PLN => 'zł',
            self::CHF => 'Fr',
            self::JPY => '¥',
            self::AUD => 'A$',
            self::CAD => 'C$',
        };
    }

    /**
     * Human-readable label for each currency.
     */
    public function label(): string
    {
        return match ($this) {
            self::EUR => 'Euro',
            self::USD => 'US Dollar',
            self::GBP => 'British Pound',
            self::CZK => 'Czech Koruna',
            self::PLN => 'Polish Zloty',
            self::CHF => 'Swiss Franc',
            self::JPY => 'Japanese Yen',
            self::AUD => 'Australian Dollar',
            self::CAD => 'Canadian Dollar',
        };
    }

    /**
     * Check if currency is European.
     */
    public function isEuropean(): bool
    {
        return in_array($this, [
            self::EUR, self::CZK, self::PLN, self::CHF, self::GBP,
        ], true);
    }

    /**
     * Return all currency codes as array.
     *
     * @return array<string>
     */
    public static function values(): array
    {
        return array_map(fn(self $case) => $case->value, self::cases());
    }

    /**
     * Return value => label with symbol for select fields.
     *
     * @return array<string, string>
     */
    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn(self $currency) => [
                $currency->value => $currency->label() . ' (' . $currency->symbol() . ')',
            ])
            ->toArray();
    }
}
