<?php

use App\Models\Product\Product;
use App\Support\Enums\Currency;
use App\Support\Enums\ProductVisibility;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create(Product::TABLE, function (Blueprint $table) {
            // Primary Key
            $table->ulid(Product::ID)->primary()->comment('Primary key');

            // Identity & SEO
            $table->string(Product::NAME, 255)->comment('Product name');
            $table->string(Product::SLUG, 191)->unique()->index()->comment('SEO-friendly slug');
            $table->string(Product::META_TITLE, 255)->nullable()->comment('Meta title for SEO');
            $table->text(Product::META_DESCRIPTION)->nullable()->comment('Meta description for SEO');

            // Descriptions & visuals
            $table->text(Product::DESCRIPTION)->nullable()->comment('Detailed product description');
            $table->string(Product::IMAGE_PATH, 2083)->nullable()->comment('Path to the product image');

            // Pricing
            $table->decimal(Product::PRICE, 10, 2)->unsigned()->comment('Base product price');
            $table->decimal(Product::DISCOUNT, 10, 2)->unsigned()->default(0)->comment('Flat discount amount');
            $table->unsignedTinyInteger(Product::DISCOUNT_PERCENT)->nullable()->comment('Percentage discount (if used)');
            $table->decimal(Product::VAT_RATE, 5, 2)->unsigned()->default(0)->comment('VAT rate percentage');
            $table->enum(Product::CURRENCY, Currency::values())->default(Currency::EUR->value)->comment('Currency (ISO 4217)');

            // Inventory
            $table->string(Product::SKU, 50)->unique()->comment('Unique Stock Keeping Unit identifier');
            $table->unsignedInteger(Product::STOCK)->default(0)->comment('Available stock quantity');
            $table->unsignedInteger(Product::LOW_STOCK_THRESHOLD)->nullable()->comment('Threshold for low stock warning');

            // Logistics / manufacturer
            $table->decimal(Product::WEIGHT, 8, 2)->unsigned()->nullable()->default(0)->comment('Weight in kg');
            $table->string(Product::WEIGHT_UNIT, 10)->default('kg')->comment('Weight unit (e.g. kg, g)');
            $table->string(Product::BRAND, 100)->nullable()->comment('Brand name');
            $table->decimal(Product::WIDTH, 8, 2)->nullable()->unsigned()->comment('Width in cm');
            $table->decimal(Product::HEIGHT, 8, 2)->nullable()->unsigned()->comment('Height in cm');
            $table->string(Product::LENGTH_UNIT, 10)->default('cm')->comment('Unit for dimensions (e.g. cm, mm, in)');
            $table->decimal(Product::DEPTH, 8, 2)->nullable()->unsigned()->comment('Depth in cm');
            $table->json(Product::ATTRIBUTES)->nullable()->comment('Optional technical attributes or specs');

            // Availability
            $table->timestamp(Product::AVAILABLE_FROM)->nullable()->comment('Start of availability');
            $table->timestamp(Product::AVAILABLE_UNTIL)->nullable()->comment('End of availability');
            $table->timestamp(Product::DISCOUNT_START)->nullable()->comment('Start of discount');
            $table->timestamp(Product::DISCOUNT_END)->nullable()->comment('End of discount');

            // Flags / marketing
            $table->boolean(Product::IS_ACTIVE)->default(true)->comment('Whether the product is active');
            $table->boolean(Product::IS_FEATURED)->default(false)->comment('Mark product as featured');
            $table->boolean(Product::IS_NEW)->default(false)->comment('Mark product as new');
            $table->boolean(Product::IS_BESTSELLER)->default(false)->comment('Mark product as bestseller');
            $table->enum(Product::VISIBILITY, ProductVisibility::values())->default(ProductVisibility::VISIBLE->value)->comment('Visibility state of the product');
            $table->boolean(Product::IS_ARCHIVED)->default(false)->comment('If the product is archived and hidden from listings');

            // Relations
            // In the FUTURE... $table->foreignId(Product::CATEGORY_ID)->nullable()->comment('Linked category')->constrained()->nullOnDelete();

            // Meta
            $table->softDeletes();
            $table->timestamps();

            // Indexes
            $table->index(Product::IS_ACTIVE);
            $table->index(Product::IS_FEATURED);
            $table->index(Product::IS_BESTSELLER);
            $table->index(Product::IS_NEW);
            $table->index(Product::STOCK);
            // In the FUTURE... $table->index(Product::CATEGORY_ID);
            $table->index(Product::SLUG);
            $table->index(Product::SKU);
            $table->index(Product::AVAILABLE_FROM);
            $table->index(Product::AVAILABLE_UNTIL);

        });
    }

    public function down(): void
    {
        Schema::dropIfExists(Product::TABLE);
    }
};
