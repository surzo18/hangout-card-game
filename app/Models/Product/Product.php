<?php

namespace App\Models\Product;

use App\Models\_Traits\HasSoftDeletesExtended;
use App\Models\_Traits\HasTimestampsExtended;
use App\Models\Order\Order;
use App\Models\OrderProduct\OrderProduct;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * Class Product
 *
 * Represents a product in the catalog.
 *
 * @property string $id
 * @property string $name
 * @property string|null $slug
 * ...
 */
class Product extends Model
{
    use HasFactory, HasUlids, HasSoftDeletesExtended, HasTimestampsExtended;

    public const TABLE = 'products';
    protected $table = self::TABLE;

    public const ID = 'id';
    public const NAME = 'name';
    public const SLUG = 'slug';
    public const META_TITLE = 'meta_title';
    public const META_DESCRIPTION = 'meta_description';
    public const DESCRIPTION = 'description';
    public const IMAGE_PATH = 'image_path';
    public const ORIGINAL_PRICE = 'original_price';
    public const PRICE = 'price';
    public const DISCOUNT = 'discount';
    public const DISCOUNT_PERCENT = 'discount_percent';
    public const VAT_RATE = 'vat_rate';
    public const CURRENCY = 'currency';
    public const SKU = 'sku';
    public const STOCK = 'stock';
    public const LOW_STOCK_THRESHOLD = 'low_stock_threshold';
    public const WEIGHT = 'weight';
    public const WEIGHT_UNIT = 'weight_unit';
    public const BRAND = 'brand';
    public const WIDTH = 'width';
    public const HEIGHT = 'height';
    public const DEPTH = 'depth';
    public const LENGTH_UNIT = 'length_unit';
    public const ATTRIBUTES = 'attributes';
    public const AVAILABLE_FROM = 'available_from';
    public const AVAILABLE_UNTIL = 'available_until';
    public const DISCOUNT_START = 'discount_start';
    public const DISCOUNT_END = 'discount_end';
    public const IS_ACTIVE = 'is_active';
    public const IS_FEATURED = 'is_featured';
    public const IS_NEW = 'is_new';
    public const IS_BESTSELLER = 'is_bestseller';
    public const VISIBILITY = 'visibility';
    public const IS_ARCHIVED = 'is_archived';
    public const CATEGORY_ID = 'category_id';

    protected $fillable = [
        self::NAME,
        self::SLUG,
        self::META_TITLE,
        self::META_DESCRIPTION,
        self::DESCRIPTION,
        self::IMAGE_PATH,
        self::ORIGINAL_PRICE,
        self::PRICE,
        self::DISCOUNT,
        self::DISCOUNT_PERCENT,
        self::VAT_RATE,
        self::CURRENCY,
        self::SKU,
        self::STOCK,
        self::LOW_STOCK_THRESHOLD,
        self::WEIGHT,
        self::WEIGHT_UNIT,
        self::BRAND,
        self::WIDTH,
        self::HEIGHT,
        self::DEPTH,
        self::LENGTH_UNIT,
        self::ATTRIBUTES,
        self::AVAILABLE_FROM,
        self::AVAILABLE_UNTIL,
        self::DISCOUNT_START,
        self::DISCOUNT_END,
        self::IS_ACTIVE,
        self::IS_FEATURED,
        self::IS_NEW,
        self::IS_BESTSELLER,
        self::VISIBILITY,
        self::IS_ARCHIVED,
        self::CATEGORY_ID,
    ];

    protected $casts = [
        self::ORIGINAL_PRICE => 'decimal:2',
        self::PRICE => 'decimal:2',
        self::DISCOUNT => 'decimal:2',
        self::DISCOUNT_PERCENT => 'decimal:2',
        self::VAT_RATE => 'decimal:2',
        self::STOCK => 'integer',
        self::WEIGHT => 'decimal:2',
        self::WIDTH => 'decimal:2',
        self::HEIGHT => 'decimal:2',
        self::DEPTH => 'decimal:2',
        self::IS_ACTIVE => 'boolean',
        self::IS_FEATURED => 'boolean',
        self::IS_NEW => 'boolean',
        self::IS_BESTSELLER => 'boolean',
        self::IS_ARCHIVED => 'boolean',
        self::ATTRIBUTES => 'array',
        self::AVAILABLE_FROM => 'datetime',
        self::AVAILABLE_UNTIL => 'datetime',
        self::DISCOUNT_START => 'datetime',
        self::DISCOUNT_END => 'datetime',
    ];

    /**
     * Orders that include this product.
     *
     * @return BelongsToMany
     */
    public function orders(): BelongsToMany
    {
        return $this->belongsToMany(Order::class, OrderProduct::TABLE)
            ->withPivot(OrderProduct::QUANTITY, self::PRICE);
    }
}
