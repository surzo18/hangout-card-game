<?php

namespace App\Repositories\Settings;

use App\Models\Setting\Setting;
use App\Repositories\Settings;
use App\Repositories\WriteableModelRepository;
use App\Support\Enums\SettingsEnum;

/**
 * Class SettingRepository
 *
 * Handles application settings using SettingKey enum.
 */
class SettingRepository extends WriteableModelRepository implements ISettingsRepository
{
    public function __construct(Setting $model)
    {
        parent::__construct($model);
    }

    /**
     * Get a casted value by key.
     */
    public function getValueByKey(SettingsEnum $key, mixed $default = null): mixed
    {
        $setting = $this->findBy(Setting::KEY, $key->value);

        if (! $setting) {
            return $default;
        }

        return $this->castValue($setting->value, $setting->type->value);
    }

    /**
     * Get multiple casted setting values by keys.
     *
     * @param SettingsEnum[] $keys
     * @return array<string, mixed>
     */
    public function getValuesByKeys(array $keys): array
    {
        $stringKeys = array_map(fn(SettingsEnum $key) => $key->value, $keys);

        return $this->query()
            ->whereIn('key', $stringKeys)
            ->get()
            ->mapWithKeys(fn(Setting $setting) => [
                $setting->key => $this->castValue($setting->value, $setting->type->value),
            ])
            ->toArray();
    }

    /**
     * Set or update a setting with inferred type.
     */
    public function setValueByKey(SettingsEnum $key, mixed $value): void
    {
        [$type, $castedValue] = $this->prepareValue($value);

        $this->query()->updateOrCreate(
            ['key' => $key->value],
            ['type' => $type, 'value' => $castedValue]
        );
    }

    /**
     * Check if a setting with given key exists.
     */
    public function hasKey(SettingsEnum $key): bool
    {
        return $this->existsBy('key', $key->value);
    }

    /**
     * Bulk upsert settings (key => value) with automatic type detection.
     */
    public function bulkUpsert(array $settings): void
    {
        $data = collect($settings)->map(function ($value, $key) {
            [$type, $casted] = $this->prepareValue($value);
            return ['key' => $key, 'type' => $type, 'value' => $casted];
        })->values()->toArray();

        $this->bulkUpdate($data, 'key', ['type', 'value']);
    }

    /**
     * Cast value according to type.
     */
    protected function castValue(string $value, string $type): mixed
    {
        return match ($type) {
            'bool'   => filter_var($value, FILTER_VALIDATE_BOOLEAN),
            'int'    => (int) $value,
            'float'  => (float) $value,
            'json'   => json_decode($value, true),
            default  => $value,
        };
    }

    /**
     * Prepare value for storage with inferred type and casted value.
     *
     * @param mixed $value
     * @return array{string, string}
     */
    /**
     * @return array{type: string, value: string}
     */
    protected function prepareValue(mixed $value): array
    {
        return match (true) {
            is_bool($value)  => ['bool',  $value ? 'true' : 'false'],
            is_int($value)   => ['int',   (string) $value],
            is_float($value) => ['float', (string) $value],
            is_array($value) => ['json',  json_encode($value)],
            default          => ['string',(string) $value],
        };
    }
}


