<?php

namespace App\Models\OrderProduct;

use App\Models\_Traits\HasTimestampsExtended;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Support\Carbon;

/**
 * Class OrderProduct
 *
 * Represents a pivot between orders and products with additional fields.
 *
 * @property int $id
 * @property string $order_id
 * @property string $product_id
 * @property int $quantity
 * @property float $price
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class OrderProduct extends Pivot
{
    use HasFactory, HasTimestampsExtended;

    public const TABLE = 'order_product';
    protected $table = self::TABLE;

    public const ID = 'id';
    public const ORDER_ID = 'order_id';
    public const PRODUCT_ID = 'product_id';
    public const QUANTITY = 'quantity';
    public const PRICE = 'price';

    protected $fillable = [
        self::ORDER_ID,
        self::PRODUCT_ID,
        self::QUANTITY,
        self::PRICE,
    ];

    protected $casts = [
        self::QUANTITY => 'int',
        self::PRICE => 'decimal:2',
    ];
}
