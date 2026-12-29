<?php

namespace Tests\Feature\Controller\Admin;

use App\Models\Shipping\Shipping;
use App\Models\User\User;
use App\Support\Constants\RouteNames\Admin\RouteNamesAdmin;
use App\Support\Constants\ViewNames\Admin\ViewNamesAdmin;
use App\Support\Enums\FlashType;
use App\Support\Enums\ShippingMethod;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminShippingControllerTest extends TestCase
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
    public function it_displays_shipping_index_page(): void
    {
        $response = $this->get(route(RouteNamesAdmin::SHIPPINGS));

        $response->assertOk();
        $response->assertViewIs(ViewNamesAdmin::SHIPPINGS);
    }

    /** @test */
    public function it_displays_edit_shipping_page(): void
    {
        $shipping = Shipping::factory()->create([
            Shipping::NAME => ShippingMethod::PACKETA_HOME_DELIVERY->value,
        ]);

        $response = $this->get(route(RouteNamesAdmin::SHIPPINGS_UPDATE, $shipping->id));

        $response->assertOk();
        $response->assertViewIs(ViewNamesAdmin::SHIPPINGS_UPDATE);
        $response->assertSee($shipping->name);
    }

    /** @test */
    public function it_updates_shipping_and_redirects(): void
    {
        $shipping = Shipping::factory()->packetaHomeDelivery()->create();

        $response = $this->patch(route(RouteNamesAdmin::SHIPPINGS_UPDATE_PATCH, $shipping->id), [
            Shipping::NAME => ShippingMethod::PACKETA_HOME_DELIVERY->value,
            Shipping::LABEL => 'Fast shipping',
            Shipping::PRICE => 7.50,
            Shipping::CURRENCY => $shipping->currency,
            Shipping::IS_ACTIVE => true,
            Shipping::EXTERNAL_PROVIDER => false,
            Shipping::SORT_ORDER => 1,
            Shipping::DESCRIPTION => 'Updated description',
            Shipping::CONFIG => [],
        ]);

        $response->assertRedirect(route(RouteNamesAdmin::SHIPPINGS));
        $response->assertSessionHas(FlashType::SUCCESS->value, __('Shipping option updated.'));

        $this->assertDatabaseHas(Shipping::TABLE, [
            Shipping::ID => $shipping->id,
            Shipping::NAME => ShippingMethod::PACKETA_HOME_DELIVERY->value,
            Shipping::PRICE => 7.50,
        ]);
    }
}
