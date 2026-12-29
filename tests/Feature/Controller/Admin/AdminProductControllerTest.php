<?php

namespace Tests\Feature\Controller\Admin;

use App\Models\Product\Product;
use App\Models\User\User;
use App\Support\Constants\RouteNames\Admin\RouteNamesAdmin;
use App\Support\Constants\ViewNames\Admin\ViewNamesAdmin;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminProductControllerTest extends TestCase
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
    public function it_displays_paginated_product_list_on_index_page(): void
    {
        Product::factory()->count(20)->create();

        $response = $this->get(route(RouteNamesAdmin::PRODUCTS));

        $response->assertOk();
        $response->assertViewIs(ViewNamesAdmin::PRODUCTS);
        $response->assertSee(Product::first()->name);
    }

    /** @test */
    public function it_displays_product_detail_on_show_page(): void
    {
        $product = Product::factory()->create();

        $response = $this->get(route(RouteNamesAdmin::PRODUCTS_SHOW, $product->id));

        $response->assertOk();
        $response->assertViewIs(ViewNamesAdmin::PRODUCTS_SHOW);
        $response->assertSee($product->name);
    }

    /** @test */
    public function it_displays_product_creation_form(): void
    {
        $response = $this->get(route(RouteNamesAdmin::PRODUCTS_CREATE));

        $response->assertOk();
        $response->assertViewIs(ViewNamesAdmin::PRODUCTS_CREATE);
    }

    /** @test */
    public function it_creates_a_product_and_redirects_to_show(): void
    {
        $this->withoutExceptionHandling();

        $payload = [
            Product::NAME => 'Test Product',
            Product::DESCRIPTION => 'Short description.',
            Product::SKU => 'SKU-123456',
            Product::ORIGINAL_PRICE => 15.00,
            Product::PRICE => 9.99,
            Product::STOCK => 100,
            Product::IS_ACTIVE => '1',
            Product::SLUG => 'test-product',
        ];

        $response = $this->post(route(RouteNamesAdmin::PRODUCTS_STORE), $payload);

        $product = Product::where(Product::SKU, $payload[Product::SKU])->first();
        $this->assertNotNull($product, 'Product was not created in the database');

        $response->assertRedirect(route(RouteNamesAdmin::PRODUCTS_SHOW, $product->id));
        $this->assertDatabaseHas(Product::TABLE, [
            Product::NAME => $payload[Product::NAME],
            Product::SKU => $payload[Product::SKU],
            Product::ORIGINAL_PRICE => $payload[Product::ORIGINAL_PRICE],
        ]);
    }

    /** @test */
    public function it_displays_product_edit_form(): void
    {
        $product = Product::factory()->create();

        $response = $this->get(route(RouteNamesAdmin::PRODUCTS_EDIT, $product->id));

        $response->assertOk();
        $response->assertViewIs(ViewNamesAdmin::PRODUCTS_SHOW);
        $response->assertSee($product->name);
    }

    /** @test */
    public function it_updates_a_product_and_redirects_to_show(): void
    {
        // Arrange: create a product
        $product = Product::factory()->create([
            Product::NAME => 'Old Name',
            Product::DESCRIPTION => 'Old description.',
            Product::SKU => 'SKU-0001',
            Product::ORIGINAL_PRICE => 20,
            Product::PRICE => 10,
            Product::STOCK => 5,
            Product::IS_ACTIVE => false,
        ]);

        $payload = [
            Product::NAME => 'Updated Product',
            Product::DESCRIPTION => 'Updated description.',
            Product::SKU => 'SKU-0001', // must remain same to pass unique check
            Product::ORIGINAL_PRICE => 25,
            Product::PRICE => 19.99,
            Product::STOCK => 50,
            Product::IS_ACTIVE => true,
        ];

        $response = $this->patch(route(RouteNamesAdmin::PRODUCTS_UPDATE, $product->id), $payload);

        $response->assertRedirect(route(RouteNamesAdmin::PRODUCTS_SHOW, $product->id));

        $this->assertDatabaseHas(Product::TABLE, [
            Product::ID => $product->id,
            Product::NAME => $payload[Product::NAME],
            Product::DESCRIPTION => $payload[Product::DESCRIPTION],
            Product::ORIGINAL_PRICE => $payload[Product::ORIGINAL_PRICE],
            Product::PRICE => $payload[Product::PRICE],
            Product::STOCK => $payload[Product::STOCK],
            Product::IS_ACTIVE => true,
        ]);
    }

    /** @test */
    public function it_deletes_a_product_and_redirects_to_index(): void
    {
        $product = Product::factory()->create();

        $response = $this->delete(route(RouteNamesAdmin::PRODUCTS_DELETE, $product->id));

        $response->assertRedirect(route(RouteNamesAdmin::PRODUCTS));

        $this->assertSoftDeleted(Product::class, [
            Product::ID => $product->id,
        ]);
    }
}
