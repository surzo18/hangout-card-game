<?php

namespace App\Repositories\Settings;

use App\Repositories\IWriteableModelRepository;
use App\Support\Enums\SettingsEnum;

interface ISettingsRepository extends IWriteableModelRepository
{
    /**
     * Get a single casted setting value by key or return default.
     *
     * @param SettingsEnum $key
     * @param mixed|null $default
     * @return mixed
     */
    public function getValueByKey(SettingsEnum $key, mixed $default = null): mixed;

    /**
     * Get multiple casted values by setting keys.
     *
     * @param SettingsEnum[] $keys
     * @return array<string, mixed> key => casted value
     */
    public function getValuesByKeys(array $keys): array;

    /**
     * Set or update a setting value with automatic type detection.
     *
     * @param SettingsEnum $key
     * @param mixed $value
     * @return void
     */
    public function setValueByKey(SettingsEnum $key, mixed $value): void;

    /**
     * Bulk upsert multiple settings with automatic type detection.
     *
     * @param array<string, mixed> $settings key => raw value
     * @return void
     */
    public function bulkUpsert(array $settings): void;

    /**
     * Check if a setting exists by its key.
     *
     * @param SettingsEnum $key
     * @return bool
     */
    public function hasKey(SettingsEnum $key): bool;
}
