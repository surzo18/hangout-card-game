<?php

namespace App\Support\Enums;

/**
 * Enum SettingsEnum
 *
 * Represents predefined application settings with metadata.
 *
 * @method static self ALLOW_PURCHASES()
 * @method static self DISCOUNTS_ENABLED()
 * @method static self PRODUCT_PRICE()
 */
enum SettingsEnum: string
{
    case ALLOW_PURCHASES     = 'allow_purchases';
    case DISCOUNTS_ENABLED   = 'discounts_enabled';
    case PRODUCT_PRICE       = 'product_price';

    /**
     * Get full array definition of the setting.
     *
     * @return array{
     *     key: string,
     *     type: string,
     *     value: string,
     *     group: string,
     *     label: string,
     *     description: string
     * }
     */
    public function definition(): array
    {
        return [
            'key' => $this->value,
            'type' => $this->type()->value,
            'value' => $this->defaultValue(),
            'group' => $this->group(),
            'label' => $this->label(),
            'description' => $this->description(),
        ];
    }

    /**
     * Get setting type.
     */
    public function type(): SettingType
    {
        return match ($this) {
            self::ALLOW_PURCHASES,
            self::DISCOUNTS_ENABLED => SettingType::BOOL,
            self::PRODUCT_PRICE     => SettingType::FLOAT,
        };
    }

    /**
     * Get default stored (string) value.
     */
    public function defaultValue(): string
    {
        return match ($this) {
            self::ALLOW_PURCHASES   => 'true',
            self::DISCOUNTS_ENABLED => 'false',
            self::PRODUCT_PRICE     => '20.0',
        };
    }

    /**
     * Get setting label.
     */
    public function label(): string
    {
        return match ($this) {
            self::ALLOW_PURCHASES   => 'Allow Purchases',
            self::DISCOUNTS_ENABLED => 'Enable Discounts',
            self::PRODUCT_PRICE     => 'Default Product Price',
        };
    }

    /**
     * Get setting description.
     */
    public function description(): string
    {
        return match ($this) {
            self::ALLOW_PURCHASES   => 'Enable or disable the ability to purchase products.',
            self::DISCOUNTS_ENABLED => 'Toggle discount support across the app.',
            self::PRODUCT_PRICE     => 'The default price for newly added products.',
        };
    }

    /**
     * Get logical group name.
     */
    public function group(): string
    {
        return 'pricing';
    }

    /**
     * Return all definitions as an array.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function definitions(): array
    {
        return array_map(
            fn(self $setting) => $setting->definition(),
            self::cases()
        );
    }
}
