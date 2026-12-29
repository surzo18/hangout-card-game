<?php

namespace App\Models\Shipping;

use App\Models\_Traits\HasSoftDeletesExtended;
use App\Models\_Traits\HasTimestampsExtended;
use App\Support\Enums\ShippingMethod;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * Class Shipping
 *
 * @property string $id
 * @property ShippingMethod $name
 * @property string $label
 * @property string|null $description
 * @property float $price
 * @property string $currency
 * @property bool $is_active
 * @property int $sort_order
 * @property bool $external_provider
 * @property array|null $config
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property Carbon|null $deleted_at
 */
class Shipping extends Model
{
    use HasUuids, HasFactory, HasSoftDeletesExtended, HasTimestampsExtended;

    public const TABLE = 'shippings';
    protected $table = self::TABLE;

    // Column constants
    public const ID = 'id';
    public const NAME = 'name';
    public const LABEL = 'label';
    public const DESCRIPTION = 'description';
    public const PRICE = 'price';
    public const CURRENCY = 'currency';
    public const IS_ACTIVE = 'is_active';
    public const SORT_ORDER = 'sort_order';
    public const EXTERNAL_PROVIDER = 'external_provider';
    public const CONFIG = 'config';

    protected $fillable = [
        self::NAME,
        self::LABEL,
        self::DESCRIPTION,
        self::PRICE,
        self::CURRENCY,
        self::IS_ACTIVE,
        self::SORT_ORDER,
        self::EXTERNAL_PROVIDER,
        self::CONFIG,
    ];

    protected $casts = [
        self::PRICE => 'decimal:2',
        self::IS_ACTIVE => 'boolean',
        self::SORT_ORDER => 'integer',
        self::EXTERNAL_PROVIDER => 'boolean',
        self::CONFIG => 'array',
    ];
}
