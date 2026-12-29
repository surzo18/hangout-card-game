<?php

namespace App\Models\Newsletter;

use App\Models\_Traits\HasTimestampsExtended;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * Class Newsletter
 *
 * Represents a newsletter subscription entry.
 *
 * @property string $id
 * @property string $email
 * @property bool $is_active
 * @property bool $from_order
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class Newsletter extends Model
{
    use HasUuids, HasFactory, HasTimestampsExtended;

    public const TABLE = 'newsletters';
    protected $table = self::TABLE;

    // Column constants
    public const ID = 'id';
    public const EMAIL = 'email';
    public const IS_ACTIVE = 'is_active';
    public const FROM_ORDER = 'from_order';

    protected $fillable = [
        self::EMAIL,
        self::IS_ACTIVE,
        self::FROM_ORDER,
    ];

    protected $casts = [
        self::IS_ACTIVE => 'boolean',
        self::FROM_ORDER => 'boolean',
        self::CREATED_AT => 'datetime',
        self::UPDATED_AT => 'datetime',
    ];
}
