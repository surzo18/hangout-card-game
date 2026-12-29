<?php

namespace App\Models\Cache;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Cache
 *
 * Represents a row in the Laravel cache table.
 *
 * @property string $key
 * @property string $value
 * @property int $expiration
 */
class Cache extends Model
{
    public const TABLE = 'cache';
    protected $table = self::TABLE;

    public $timestamps = false;
    public $incrementing = false;
    protected $primaryKey = self::KEY;

    // Field constants
    public const KEY = 'key';
    public const VALUE = 'value';
    public const EXPIRATION = 'expiration';

    protected $fillable = [
        self::KEY,
        self::VALUE,
        self::EXPIRATION,
    ];

    protected $casts = [
        self::EXPIRATION => 'integer',
    ];
}
