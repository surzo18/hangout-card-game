<?php

namespace Database\Seeders\Product;

use App\Models\Product\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Main product
        Product::firstOrCreate(
            [Product::SKU => 'HNG-MAIN'],
            [
                Product::NAME => 'Hangout card game',
                Product::SLUG => 'hangout-card-game',
                Product::META_TITLE => 'Hangout Card Game',
                Product::META_DESCRIPTION => 'A party game full of challenges, questions and fun.',

                Product::DESCRIPTION => 'Hangout Card Game is a fun and engaging social game for young adults. Perfect for parties, game nights or casual hangouts.',
                Product::IMAGE_PATH => 'imgs/sample_product.jpg',

                Product::ORIGINAL_PRICE => 25.00,
                Product::PRICE => 20.00,
                Product::DISCOUNT => 5.00,
                Product::DISCOUNT_PERCENT => 20,
                Product::VAT_RATE => 20,
                Product::CURRENCY => 'EUR',

                Product::SKU => 'HNG-MAIN',
                Product::STOCK => 100,
                Product::LOW_STOCK_THRESHOLD => 5,

                Product::WEIGHT => 0.2,
                Product::WEIGHT_UNIT => 'kg',
                Product::BRAND => 'Hangout Inc.',
                Product::WIDTH => 12.0,
                Product::HEIGHT => 18.0,
                Product::DEPTH => 4.0,
                Product::LENGTH_UNIT => 'cm',
                Product::ATTRIBUTES => ['players' => '2-6', 'duration' => '15-60min'],

                Product::AVAILABLE_FROM => now()->subDays(5),
                Product::AVAILABLE_UNTIL => now()->addMonths(6),
                Product::DISCOUNT_START => now()->subDays(2),
                Product::DISCOUNT_END => now()->addDays(10),

                Product::IS_ACTIVE => true,
                Product::IS_FEATURED => true,
                Product::IS_NEW => true,
                Product::IS_BESTSELLER => true,
                Product::IS_ARCHIVED => false,

                Product::VISIBILITY => 'visible',
                // Product::CATEGORY_ID => null, // alebo nastav konkrétnu kategóriu ak existuje
            ]
        );


        // Factory products
        Product::factory()->count(10)->create();
        Product::factory()->count(2)->inactive()->create();
        Product::factory()->count(2)->outOfStock()->create();
        Product::factory()->count(2)->featured()->create();
        Product::factory()->count(2)->asNew()->create();
        Product::factory()->count(2)->bestseller()->create();
        Product::factory()->count(1)->archived()->create();
        Product::factory()->count(1)->hidden()->create();
        Product::factory()->count(1)->draft()->create();
    }
}
