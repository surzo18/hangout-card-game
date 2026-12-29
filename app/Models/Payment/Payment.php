<?php

namespace App\Models\Payment;

use App\Models\_Traits\HasSoftDeletesExtended;
use App\Models\_Traits\HasTimestampsExtended;
use App\Models\Order\Order;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * Class Payment
 *
 * Represents a Stripe or other external payment associated with an order.
 *
 * @property string $id
 * @property string $order_id
 * @property string $stripe_id
 * @property string $stripe_status
 * @property string|null $method
 * @property string|null $card_fullname
 * @property string|null $billing_address
 * @property string|null $billing_address_line2
 * @property string|null $billing_city
 * @property string|null $billing_state
 * @property string|null $billing_postal_code
 * @property string|null $charge_id
 * @property string|null $charge_status
 * @property Carbon|null $charge_created_at
 * @property string|null $payment_brand
 * @property string|null $payment_last4
 * @property int|null $payment_exp_month
 * @property int|null $payment_exp_year
 * @property string|null $receipt_url
 * @property int $amount
 * @property string $currency
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class Payment extends Model
{
    use HasUuids, HasFactory, HasSoftDeletesExtended, HasTimestampsExtended;

    public const TABLE = 'payments';
    protected $table = self::TABLE;

    // --- Fields ---
    public const ID = 'id';
    public const ORDER_ID = 'order_id';
    public const STRIPE_ID = 'stripe_id';
    public const STRIPE_STATUS = 'stripe_status';
    public const METHOD = 'method';
    public const CARD_FULLNAME = 'card_fullname';
    public const BILLING_ADDRESS = 'billing_address';
    public const BILLING_ADDRESS_LINE2 = 'billing_address_line2';
    public const BILLING_CITY = 'billing_city';
    public const BILLING_STATE = 'billing_state';
    public const BILLING_POSTAL_CODE = 'billing_postal_code';
    public const CHARGE_ID = 'charge_id';
    public const CHARGE_STATUS = 'charge_status';
    public const CHARGE_CREATED_AT = 'charge_created_at';
    public const PAYMENT_BRAND = 'payment_brand';
    public const PAYMENT_LAST4 = 'payment_last4';
    public const PAYMENT_EXP_MONTH = 'payment_exp_month';
    public const PAYMENT_EXP_YEAR = 'payment_exp_year';
    public const RECEIPT_URL = 'receipt_url';
    public const AMOUNT = 'amount';
    public const CURRENCY = 'currency';

    protected $fillable = [
        self::ORDER_ID,
        self::STRIPE_ID,
        self::STRIPE_STATUS,
        self::METHOD,
        self::CARD_FULLNAME,
        self::BILLING_ADDRESS,
        self::BILLING_ADDRESS_LINE2,
        self::BILLING_CITY,
        self::BILLING_STATE,
        self::BILLING_POSTAL_CODE,
        self::CHARGE_ID,
        self::CHARGE_STATUS,
        self::CHARGE_CREATED_AT,
        self::PAYMENT_BRAND,
        self::PAYMENT_LAST4,
        self::PAYMENT_EXP_MONTH,
        self::PAYMENT_EXP_YEAR,
        self::RECEIPT_URL,
        self::AMOUNT,
        self::CURRENCY,
    ];

    protected $casts = [
        self::CHARGE_CREATED_AT => 'datetime',
        self::PAYMENT_EXP_MONTH => 'integer',
        self::PAYMENT_EXP_YEAR => 'integer',
        self::AMOUNT => 'integer',
    ];

    /**
     * Get the order that this model belongs to.
     *
     * @return BelongsTo
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
