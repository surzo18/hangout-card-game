<?php

namespace App\Models\TrackingVisit;

use App\Models\_Traits\HasSoftDeletesExtended;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * Class TrackingVisit
 *
 * Represents a single visit to the application via a tracked source.
 *
 * @property string $id
 * @property string $source
 * @property string $ip_address
 * @property string $user_agent
 * @property string|null $referer
 * @property string|null $session_id
 * @property string|null $country
 * @property string|null $city
 * @property string|null $device_type
 * @property bool $is_unique
 * @property Carbon $visited_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class TrackingVisit extends Model
{
    use HasFactory, HasUlids;

    public const TABLE = 'tracking_visits';
    protected $table = self::TABLE;

    // --- Field constants ---
    public const ID = 'id';
    public const SOURCE = 'source';
    public const IP_ADDRESS = 'ip_address';
    public const USER_AGENT = 'user_agent';
    public const REFERER = 'referer';
    public const SESSION_ID = 'session_id';
    public const COUNTRY = 'country';
    public const CITY = 'city';
    public const DEVICE_TYPE = 'device_type';
    public const IS_UNIQUE = 'is_unique';
    public const VISITED_AT = 'visited_at';

    protected $fillable = [
        self::SOURCE,
        self::IP_ADDRESS,
        self::USER_AGENT,
        self::REFERER,
        self::SESSION_ID,
        self::COUNTRY,
        self::CITY,
        self::DEVICE_TYPE,
        self::IS_UNIQUE,
        self::VISITED_AT,
    ];

    protected $casts = [
        self::IS_UNIQUE => 'boolean',
        self::VISITED_AT => 'datetime',
    ];
}
