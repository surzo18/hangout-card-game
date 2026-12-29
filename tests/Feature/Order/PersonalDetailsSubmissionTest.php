<?php

namespace Tests\Feature\SubmitOrder;

use App\Models\Order\Order;
use App\Models\OrderProduct\OrderProduct;
use App\Models\Product\Product;
use App\Models\Shipping\Shipping;
use App\Support\Constants\RouteNames\RouteNamesCheckout;
use App\Support\Enums\ShippingMethod;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PersonalDetailsSubmissionTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_submits_valid_personal_details_and_redirects_to_payment()
    {
        $order = Order::factory()->create();
        $shipping = Shipping::factory()->specific(ShippingMethod::PACKETA_HOME_DELIVERY);
        $product = Product::factory()->create([
            Product::PRICE => 990,
        ]);

        $quantity = fake()->numberBetween(1, 5);

        $response = $this->post(route(RouteNamesCheckout::PERSONAL_DETAILS_SUBMIT, $order->id), [
            Order::ID => $order->id,
            Order::EMAIL => fake()->safeEmail(),
            Order::FIRSTNAME => fake()->firstName(),
            Order::SURNAME => fake()->lastName(),
            Order::PHONE => fake()->phoneNumber(),
            Order::STREET => fake()->streetName(),
            Order::HOUSE_NUMBER => fake()->buildingNumber(),
            Order::CITY => fake()->city(),
            Order::POSTAL_CODE => '12345',
            Order::COUNTRY => fake()->country(),
            Order::PAYMENT_METHOD => \App\Support\Enums\PaymentMethod::CARD->value,
            Order::AGREE_TERMS => true,
            Order::CONFIRM_AGE => true,
            Order::SUBSCRIBE_NEWSLETTER => true,
            Order::SHIPPING_TYPE => $shipping->name,
            Product::TABLE => [
                [Product::ID => $product->id, OrderProduct::QUANTITY => $quantity],
            ],
        ]);

        $response->assertRedirect(route(RouteNamesCheckout::PAYMENT, ['order_id' => $order->id]));

        $this->assertDatabaseHas(OrderProduct::TABLE, [
            OrderProduct::ORDER_ID => $order->id,
            OrderProduct::PRODUCT_ID => $product->id,
            OrderProduct::QUANTITY => $quantity,
        ]);
    }

    /** @test */
    public function it_returns_validation_errors_if_required_fields_are_missing()
    {
        $response = $this->post(route(RouteNamesCheckout::PERSONAL_DETAILS_SUBMIT, 'non-existing-id'), []);

        $response = $this->post(route(RouteNamesCheckout::PERSONAL_DETAILS_STEP, 'non-existing-id'), []);

        $response = $this->post(route(RouteNamesCheckout::PERSONAL_DETAILS_STEP, 'non-existing-id'), []);

        $response->assertSessionHasErrors([
            Order::ID,
            Order::EMAIL,
            Order::FIRSTNAME,
            Order::SURNAME,
            Order::PHONE,
            Order::STREET,
            Order::HOUSE_NUMBER,
            Order::CITY,
            Order::POSTAL_CODE,
            Order::COUNTRY,
            Order::PAYMENT_METHOD,
            Order::CONFIRM_AGE,
            Order::AGREE_TERMS,
            Order::SHIPPING_TYPE,
            Product::TABLE,
        ]);

        $this->assertCount(15, session('errors')->keys());
    }

    /** @test */
    public function it_submits_personal_details_with_pickup_point_and_redirects_to_payment()
    {
        $order = Order::factory()->create();
        $product = Product::factory()->create([Product::PRICE => 990]);
        $shipping = Shipping::factory()->packetaHomeDelivery()->create();
        $quantity = fake()->numberBetween(1, 5);
        $zboxId = 'ZB-TEST123';
        $zboxName = 'Zásielkovňa - Bratislava';

        $response = $this->post(route(RouteNamesCheckout::PERSONAL_DETAILS_SUBMIT, $order->id), [
            Order::ID => $order->id,
            Order::EMAIL => fake()->safeEmail(),
            Order::FIRSTNAME => fake()->firstName(),
            Order::SURNAME => fake()->lastName(),
            Order::PHONE => fake()->phoneNumber(),
            Order::STREET => fake()->streetName(),
            Order::HOUSE_NUMBER => fake()->buildingNumber(),
            Order::CITY => fake()->city(),
            Order::POSTAL_CODE => '12345',
            Order::COUNTRY => fake()->country(),
            Order::PAYMENT_METHOD => \App\Support\Enums\PaymentMethod::CARD->value,
            Order::AGREE_TERMS => true,
            Order::CONFIRM_AGE => true,
            Order::SUBSCRIBE_NEWSLETTER => true,
            Order::SHIPPING_TYPE => $shipping->name,
            Order::ZBOX_ID => $zboxId,
            Order::ZBOX_NAME => $zboxName,
            Product::TABLE => [
                [Product::ID => $product->id, OrderProduct::QUANTITY => $quantity],
            ],
        ]);

        $response->assertRedirect(route(RouteNamesCheckout::PAYMENT, ['order_id' => $order->id]));

        $this->assertDatabaseHas(OrderProduct::TABLE, [
            OrderProduct::ORDER_ID => $order->id,
            OrderProduct::PRODUCT_ID => $product->id,
            OrderProduct::QUANTITY => $quantity,
        ]);

        $this->assertDatabaseHas(Order::TABLE, [
            Order::ID => $order->id,
            Order::SHIPPING_TYPE => $shipping->id,
            Order::ZBOX_ID => $zboxId,
            Order::ZBOX_NAME => $zboxName,
        ]);
    }
}
