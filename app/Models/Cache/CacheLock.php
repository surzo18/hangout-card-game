<?php

namespace App\Models\Cache;

use Illuminate\Database\Eloquent\Model;

/**
 * Class CacheLock
 *
 * Represents a lock entry in the cache_locks table.
 *
 * @property string $key
 * @property string $owner
 * @property int $expiration
 */
class CacheLock extends Model
{
    public const TABLE = 'cache_locks';
    protected $table = self::TABLE;

    public $timestamps = false;
    public $incrementing = false;
    protected $primaryKey = self::KEY;

    public const KEY = 'key';
    public const OWNER = 'owner';
    public const EXPIRATION = 'expiration';

    protected $fillable = [
        self::KEY,
        self::OWNER,
        self::EXPIRATION,
    ];

    protected $casts = [
        self::EXPIRATION => 'integer',
    ];
}
