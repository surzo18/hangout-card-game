<?php

namespace App\Models\PersonalAccessToken;

use App\Models\_Traits\HasTimestampsExtended;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * Class PersonalAccessToken
 *
 * Represents a personal API access token (used with Laravel Sanctum).
 *
 * @property int $id
 * @property string $tokenable_type
 * @property int $tokenable_id
 * @property string $name
 * @property string $token
 * @property string|null $abilities
 * @property Carbon|null $last_used_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class PersonalAccessToken extends Model
{
    use HasFactory, HasTimestampsExtended;

    public const TABLE = 'personal_access_tokens';
    protected $table = self::TABLE;

    // Fields
    public const ID = 'id';
    public const TOKENABLE_TYPE = 'tokenable_type';
    public const TOKENABLE_ID = 'tokenable_id';
    public const NAME = 'name';
    public const TOKEN = 'token';
    public const ABILITIES = 'abilities';
    public const LAST_USED_AT = 'last_used_at';

    protected $fillable = [
        self::TOKENABLE_TYPE,
        self::TOKENABLE_ID,
        self::NAME,
        self::TOKEN,
        self::ABILITIES,
        self::LAST_USED_AT,
    ];

    protected $casts = [
        self::LAST_USED_AT => 'datetime',
        self::ABILITIES => 'json',
    ];
}
