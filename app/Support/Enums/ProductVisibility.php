<?php

namespace App\Support\Enums;

/**
 * Enum ProductVisibility
 *
 * Defines possible visibility states for products.
 *
 * @method static self VISIBLE()
 * @method static self HIDDEN()
 * @method static self DRAFT()
 * @method static self ARCHIVED()
 * @method static self PREORDER()
 * @method static self OUT_OF_STOCK()
 */
enum ProductVisibility: string
{
    case VISIBLE       = 'visible';
    case HIDDEN        = 'hidden';
    case DRAFT         = 'draft';
    case ARCHIVED      = 'archived';
    case PREORDER      = 'preorder';
    case OUT_OF_STOCK  = 'out_of_stock';

    /**
     * Human-readable label for UI.
     *
     * @return string
     */
    public function label(): string
    {
        return match ($this) {
            self::VISIBLE       => 'Visible',
            self::HIDDEN        => 'Hidden',
            self::DRAFT         => 'Draft',
            self::ARCHIVED      => 'Archived',
            self::PREORDER      => 'Preorder',
            self::OUT_OF_STOCK  => 'Out of Stock',
        };
    }

    /**
     * Return all enum values as array of strings.
     *
     * @return array<string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * Return associative array for select inputs: value => label.
     *
     * @return array<string, string>
     */
    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn(self $v) => [$v->value => $v->label()])
            ->toArray();
    }

    /**
     * Determine if product is customer-visible.
     *
     * @return bool
     */
    public function isPublic(): bool
    {
        return in_array($this, [
            self::VISIBLE,
            self::PREORDER,
            self::OUT_OF_STOCK,
        ], true);
    }
}
