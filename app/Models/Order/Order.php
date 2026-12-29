<?php

namespace App\Models\Order;

use App\Models\_Traits\HasSoftDeletesExtended;
use App\Models\_Traits\HasTimestampsExtended;
use App\Models\OrderHistory\OrderHistory;
use App\Models\OrderProduct\OrderProduct;
use App\Models\Payment\Payment;
use App\Models\Product\Product;
use App\Models\Shipping\Shipping;
use App\Support\Enums\ShippingMethod;
use App\Support\Enums\OrderStatus;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Carbon;

/**
 * Class Order
 *
 * @property string $id
 * @property int $order_number
 * @property string $email
 * @property string|null $firstname
 * @property string|null $surname
 * @property string|null $phone
 * @property string|null $street
 * @property string|null $house_number
 * @property string|null $city
 * @property string|null $postal_code
 * @property string|null $country
 * @property \App\Support\Enums\PaymentMethod $payment_method
 * @property int|null $order_total_price
 * @property string $currency
 * @property OrderStatus $status
 * @property ShippingMethod $shipping_type
 * @property string|null $zbox_name
 * @property string|null $zbox_id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class Order extends Model
{
    use HasUuids, HasFactory, HasSoftDeletesExtended, HasTimestampsExtended;

    public const TABLE = 'orders';
    protected $table = self::TABLE;

    // --- Fields ---w
    public const ID = 'id';
    public const ORDER_NUMBER = 'order_number';
    public const EMAIL = 'email';
    public const FIRSTNAME = 'firstname';
    public const SURNAME = 'surname';
    public const PHONE = 'phone';
    public const STREET = 'street';
    public const HOUSE_NUMBER = 'house_number';
    public const CITY = 'city';
    public const POSTAL_CODE = 'postal_code';
    public const COUNTRY = 'country';
    public const PAYMENT_METHOD = 'payment_method';
    public const ORDER_TOTAL_PRICE = 'order_total_price';
    public const CURRENCY = 'currency';
    public const STATUS = 'status';
    public const SHIPPING_TYPE = 'shipping_type';
    public const ZBOX_NAME = 'zbox_name';
    public const ZBOX_ID = 'zbox_id';
    public const AGREE_TERMS = 'agree_terms';
    public const CONFIRM_AGE = 'confirm_age';
    public const SUBSCRIBE_NEWSLETTER = 'subscribe_newsletter';

    protected $fillable = [
        self::ORDER_NUMBER,
        self::EMAIL,
        self::FIRSTNAME,
        self::SURNAME,
        self::PHONE,
        self::STREET,
        self::HOUSE_NUMBER,
        self::CITY,
        self::POSTAL_CODE,
        self::COUNTRY,
        self::PAYMENT_METHOD,
        self::ORDER_TOTAL_PRICE,
        self::CURRENCY,
        self::STATUS,
        self::SHIPPING_TYPE,
        self::ZBOX_NAME,
        self::ZBOX_ID,
        self::AGREE_TERMS,
        self::CONFIRM_AGE,
        self::SUBSCRIBE_NEWSLETTER,
    ];

    protected $casts = [
        self::STATUS => OrderStatus::class,
        self::PAYMENT_METHOD => \App\Support\Enums\PaymentMethod::class,
    ];

    /**
     * Get all related order history records, ordered from newest to oldest.
     *
     * @return HasMany
     */
    public function histories(): HasMany
    {
        return $this->hasMany(OrderHistory::class)->orderByDesc(self::CREATED_AT);
    }

    /**
     * Get all related payment records for the order.
     *
     * @return HasMany
     */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * Get the latest related payment record.
     *
     * @return HasOne
     */
    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class)->latestOfMany();
    }

    /**
     * Products attached to this order.
     *
     * @return BelongsToMany
     */
    public function products(): BelongsToMany
    {
        return $this->belongsToMany(
            Product::class,
            OrderProduct::TABLE,
            OrderProduct::ORDER_ID,
            OrderProduct::PRODUCT_ID
        )->withPivot([
            OrderProduct::QUANTITY,
            OrderProduct::PRICE,
        ])->using(OrderProduct::class)
            ->withTimestamps();
    }

    /**
     * @return void
     */
    protected static function booted(): void
    {
        static::creating(function (Order $order) {
            if (empty($order->{self::ORDER_NUMBER})) {
                $order->{self::ORDER_NUMBER} = self::generateNextOrderNumber();
            }
        });
    }

    /**
     * Generate next order number.
     *
     * @return int
     */
    public static function generateNextOrderNumber(): int
    {
        return self::max(self::ORDER_NUMBER) + 1;
    }

    /**
     * Shipping method assigned to this order.
     *
     * @return BelongsTo
     */
    public function shipping(): BelongsTo
    {
        return $this->belongsTo(Shipping::class, self::SHIPPING_TYPE);
    }
}
