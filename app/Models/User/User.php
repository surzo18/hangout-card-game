<?php

namespace App\Models\User;

use App\Models\_Traits\HasSoftDeletesExtended;
use App\Models\_Traits\HasTimestampsExtended;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

/**
 * Class User
 *
 * @property string $id
 * @property string $name
 * @property string $email
 * @property string|null $phone
 * @property string|null $avatar
 * @property string|null $timezone
 * @property string|null $email_verified_at
 * @property string $password
 * @property bool $is_admin
 */
class User extends Authenticatable
{
    use HasApiTokens, HasFactory, HasTimestampsExtended, HasSoftDeletesExtended, Notifiable;

    public const TABLE = 'users';

    protected $table = self::TABLE;

    // --- Field Constants ---
    public const ID = 'id';
    public const NAME = 'name';
    public const EMAIL = 'email';
    public const PHONE = 'phone';
    public const AVATAR = 'avatar';
    public const TIMEZONE = 'timezone';
    public const EMAIL_VERIFIED_AT = 'email_verified_at';
    public const PASSWORD = 'password';
    public const IS_ADMIN = 'is_admin';
    public const REMEMBER_TOKEN = 'remember_token';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        self::NAME,
        self::EMAIL,
        self::PHONE,
        self::AVATAR,
        self::TIMEZONE,
        self::PASSWORD,
        self::IS_ADMIN,
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        self::PASSWORD,
        self::REMEMBER_TOKEN,
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        self::EMAIL_VERIFIED_AT => 'datetime',
        self::IS_ADMIN => 'boolean',
    ];

    /**
     * Get default admin user data for seeding.
     *
     * @param string|null $email Custom email address (optional)
     * @param string|null $name Custom display name (optional)
     * @param string|null $password Plain password to be hashed (optional)
     * @return array<string, mixed>
     */
    public static function getDefaultAdminData(
        ?string $email = null,
        ?string $name = null,
        ?string $password = null
    ): array {
        // Todo: asi nejake config?
        return [
            self::NAME => $name ?? 'Demo Admin',
            self::EMAIL => $email ?? 'admin@example.com',
            self::PASSWORD => bcrypt($password ?? bin2hex(random_bytes(32))),
            self::IS_ADMIN => true,
            self::EMAIL_VERIFIED_AT => now(),
        ];
    }

    /**
     * @return bool
     */
    public function isAdmin(): bool
    {
        return (bool) $this->{self::IS_ADMIN};
    }
}
