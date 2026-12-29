<?php

namespace Database\Factories\Product;

use App\Models\Product\Product;
use App\Support\Enums\Currency;
use App\Support\Enums\LengthUnit;
use App\Support\Enums\ProductVisibility;
use App\Support\Enums\WeightUnit;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Product>
 *
 */
class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        $name = $this->faker->unique()->words(2, true);
        $originalPrice = $this->faker->randomFloat(2, 15, 50);
        $discount = $this->faker->boolean(60) ? $this->faker->randomFloat(2, 1, 10) : 0;
        $discountedPrice = round($originalPrice - $discount, 2);

        return [
            // Identity & SEO
            Product::NAME => $name,
            Product::SLUG => Str::slug($name),
            Product::META_TITLE => $this->faker->sentence(4),
            Product::META_DESCRIPTION => $this->faker->sentence(10),

            // Descriptions & visuals
            Product::DESCRIPTION => $this->faker->paragraph(),
            Product::IMAGE_PATH => $this->faker->imageUrl(640, 480, 'products', true, 'Hangout'),

            // Pricing
            Product::ORIGINAL_PRICE => $originalPrice,
            Product::PRICE => $discountedPrice,
            Product::DISCOUNT => $discount,
            Product::DISCOUNT_PERCENT => $discount > 0 ? round(($discount / $originalPrice) * 100, 2) : null,
            Product::VAT_RATE => 20.00,
            Product::CURRENCY => Currency::EUR->value,

            // Inventory
            Product::SKU => strtoupper($this->faker->bothify('HNG-###??')),
            Product::STOCK => $this->faker->numberBetween(0, 100),
            Product::LOW_STOCK_THRESHOLD => 5,

            // Logistics / manufacturer
            Product::WEIGHT => $this->faker->randomFloat(2, 0.1, 2),
            Product::WEIGHT_UNIT => WeightUnit::KILOGRAM->value,
            Product::BRAND => $this->faker->company(),
            Product::WIDTH => $this->faker->randomFloat(2, 5, 30),
            Product::HEIGHT => $this->faker->randomFloat(2, 5, 30),
            Product::LENGTH_UNIT => LengthUnit::CENTIMETER->value,
            Product::DEPTH => $this->faker->randomFloat(2, 5, 30),
            Product::ATTRIBUTES => [],

            // Availability
            Product::AVAILABLE_FROM => now()->subDays(rand(0, 30)),
            Product::AVAILABLE_UNTIL => now()->addDays(rand(30, 90)),
            Product::DISCOUNT_START => now()->subDays(rand(0, 10)),
            Product::DISCOUNT_END => now()->addDays(rand(5, 30)),

            // Flags / marketing
            Product::IS_ACTIVE => $this->faker->boolean(90),
            Product::IS_FEATURED => $this->faker->boolean(10),
            Product::IS_NEW => $this->faker->boolean(20),
            Product::IS_BESTSELLER => $this->faker->boolean(15),
            Product::VISIBILITY => ProductVisibility::VISIBLE->value,
            Product::IS_ARCHIVED => false,

            // Relations
            //Product::CATEGORY_ID => null,
        ];
    }

    /**
     * Mark product as inactive.
     *
     * @return static
     */
    public function inactive(): static
    {
        return $this->state(fn () => [
            Product::IS_ACTIVE => false,
        ]);
    }

    /**
     * Set stock to zero (simulate out of stock).
     *
     * @return static
     */
    public function outOfStock(): static
    {
        return $this->state(fn () => [
            Product::STOCK => 0,
        ]);
    }

    /**
     * Mark product as featured.
     *
     * @return static
     */
    public function featured(): static
    {
        return $this->state(fn () => [
            Product::IS_FEATURED => true,
        ]);
    }

    /**
     * Mark product as new.
     *
     * @return static
     */
    public function asNew(): static
    {
        return $this->state(fn () => [
            Product::IS_NEW => true,
        ]);
    }

    /**
     * Mark product as bestseller.
     *
     * @return static
     */
    public function bestseller(): static
    {
        return $this->state(fn () => [
            Product::IS_BESTSELLER => true,
        ]);
    }

    /**
     * Mark product as archived.
     *
     * @return static
     */
    public function archived(): static
    {
        return $this->state(fn () => [
            Product::IS_ARCHIVED => true,
        ]);
    }

    /**
     * Set product visibility to hidden.
     *
     * @return static
     */
    public function hidden(): static
    {
        return $this->state(fn () => [
            Product::VISIBILITY => ProductVisibility::HIDDEN->value,
        ]);
    }

    /**
     * Set product visibility to draft.
     *
     * @return static
     */
    public function draft(): static
    {
        return $this->state(fn () => [
            Product::VISIBILITY => ProductVisibility::DRAFT->value,
        ]);
    }
}
