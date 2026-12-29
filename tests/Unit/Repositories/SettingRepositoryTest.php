<?php

namespace Tests\Unit\Repositories;

use App\Models\Setting\Setting;
use App\Repositories\Settings\SettingRepository;
use App\Support\Enums\SettingsEnum;
use App\Support\Enums\SettingType;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Class SettingRepositoryTest
 *
 * Tests for the SettingRepository responsible for storing and retrieving
 * typed settings using enum-based keys.
 *
 * @covers \App\Repositories\Settings\SettingRepository
 * @group settings
 */
class SettingRepositoryTest extends TestCase
{
    use RefreshDatabase;

    protected SettingRepository $repository;

    /**
     * Setup the repository instance before each test.
     */
    protected function setUp(): void
    {
        parent::setUp();
        $this->repository = new SettingRepository(new Setting());
    }

    /**
     * @test
     * It stores a setting value with proper type inference and casting.
     */
    public function test_set_value_by_key_casts_and_stores_correct_type(): void
    {
        $this->repository->setValueByKey(SettingsEnum::ALLOW_PURCHASES, true);

        $setting = Setting::where('key', SettingsEnum::ALLOW_PURCHASES->value)->first();
        $this->assertEquals('bool', $setting->type->value);
        $this->assertEquals('true', $setting->value);
    }

    /**
     * @test
     * It returns the casted value based on the setting type.
     */
    public function test_get_value_by_key_returns_casted(): void
    {
        Setting::create([
            'key' => SettingsEnum::ALLOW_PURCHASES->value,
            'type' => SettingType::BOOL->value,
            'value' => 'true',
        ]);

        $this->assertSame(true, $this->repository->getValueByKey(SettingsEnum::ALLOW_PURCHASES));
    }

    /**
     * @test
     * It returns multiple casted values by setting keys.
     */
    public function test_get_values_by_keys_casts_all(): void
    {
        Setting::insert([
            ['key' => SettingsEnum::ALLOW_PURCHASES->value, 'type' => 'bool', 'value' => 'true'],
            ['key' => SettingsEnum::DISCOUNTS_ENABLED->value, 'type' => 'json', 'value' => json_encode(['a' => 1])],
        ]);

        $results = $this->repository->getValuesByKeys([
            SettingsEnum::ALLOW_PURCHASES,
            SettingsEnum::DISCOUNTS_ENABLED,
        ]);

        $this->assertTrue($results[SettingsEnum::ALLOW_PURCHASES->value]);
        $this->assertEquals(['a' => 1], $results[SettingsEnum::DISCOUNTS_ENABLED->value]);
    }

    /**
     * @test
     * It bulk upserts settings with proper type detection and casting.
     */
    public function test_bulk_upsert_casts_and_stores_all(): void
    {
        $this->repository->bulkUpsert([
            'allow_purchases' => true,
            'discounts_enabled' => ['a' => 1],
        ]);

        $this->assertDatabaseHas('settings', [
            'key' => 'allow_purchases',
            'type' => 'bool',
            'value' => 'true',
        ]);

        $this->assertDatabaseHas('settings', [
            'key' => 'discounts_enabled',
            'type' => 'json',
        ]);
    }

    /**
     * @test
     * It checks if a setting exists by its key.
     */
    public function test_has_key_detects_existence(): void
    {
        Setting::create([
            'key' => SettingsEnum::ALLOW_PURCHASES->value,
            'type' => 'string',
            'value' => 'x',
        ]);

        $this->assertTrue($this->repository->hasKey(SettingsEnum::ALLOW_PURCHASES));
        $this->assertFalse($this->repository->hasKey(SettingsEnum::DISCOUNTS_ENABLED));
    }
}
