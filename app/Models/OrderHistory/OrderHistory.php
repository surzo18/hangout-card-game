<?php

namespace App\Models\OrderHistory;

use App\Models\_Traits\HasTimestampsExtended;
use App\Models\Order\Order;
use App\Models\User\User;
use App\Support\Enums\OrderStatus;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * Class OrderHistory
 *
 * Represents a status change log for an order.
 *
 * @property string $id
 * @property string $order_id
 * @property string|null $user_id
 * @property OrderStatus $status
 * @property Carbon|null $status_changed_at
 * @property string|null $note
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read Order $order
 * @property-read User|null $user
 */
class OrderHistory extends Model
{
    use HasFactory, HasUlids, HasTimestampsExtended;

    public const TABLE = 'order_histories';

    protected $table = self::TABLE;

    // Fields
    public const ID = 'id';
    public const ORDER_ID = 'order_id';
    public const USER_ID = 'user_id';
    public const STATUS = 'status';
    public const STATUS_CHANGED_AT = 'status_changed_at';
    public const NOTE = 'note';

    protected $fillable = [
        self::ORDER_ID,
        self::USER_ID,
        self::STATUS,
        self::STATUS_CHANGED_AT,
        self::NOTE,
    ];

    protected $casts = [
        self::STATUS => OrderStatus::class,
        self::STATUS_CHANGED_AT => 'datetime',
    ];

    /**
     * Get the order associated with this model.
     *
     * @return BelongsTo
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Get the user associated with this model.
     *
     * @return BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
