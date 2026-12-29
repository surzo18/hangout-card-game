<?php

namespace Tests\Feature\Controller\Admin;

use App\Models\Setting\Setting;
use App\Models\User\User;
use App\Support\Constants\RouteNames\Admin\RouteNamesAdmin;
use App\Support\Constants\ViewNames\Admin\ViewNamesAdmin;
use App\Support\Enums\FlashType;
use App\Support\Enums\SettingsEnum;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminSettingsControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $admin = User::factory()->create([
            User::IS_ADMIN => true,
        ]);

        $this->actingAs($admin);
    }

    /** @test */
    public function it_displays_settings_index_page(): void
    {
        foreach (SettingsEnum::cases() as $enum) {
            Setting::factory()->create($enum->definition());
        }

        $response = $this->get(route(RouteNamesAdmin::SETTINGS));

        $response->assertOk();
        $response->assertViewIs(ViewNamesAdmin::SETTINGS);

        $visibleLabels = [
            SettingsEnum::ALLOW_PURCHASES->label(),
            SettingsEnum::DISCOUNTS_ENABLED->label(),
        ];

        foreach ($visibleLabels as $label) {
            $response->assertSee($label);
        }
    }

    /** @test */
    public function it_updates_settings_and_redirects(): void
    {
        $setting = Setting::factory()->create(SettingsEnum::ALLOW_PURCHASES->definition());

        $response = $this->post(route(RouteNamesAdmin::SETTINGS_UPDATE), [
            SettingsEnum::ALLOW_PURCHASES->value => '0',
        ]);

        $response->assertRedirect(route(RouteNamesAdmin::SETTINGS));
        $response->assertSessionHas(FlashType::SUCCESS->value, 'Settings updated successfully!');

        $this->assertDatabaseHas(Setting::TABLE, [
            Setting::KEY => SettingsEnum::ALLOW_PURCHASES->value,
            Setting::VALUE => '0',
        ]);
    }
}
