<?php

namespace App\Models\PasswordReset;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PasswordReset extends Model
{
    use HasFactory;

    public const TABLE = 'password_resets';
    protected $table = self::TABLE;

    public $timestamps = false;
    protected $primaryKey = null;
    public $incrementing = false;

    // Field constants
    public const EMAIL = 'email';
    public const TOKEN = 'token';
    public const CREATED_AT = 'created_at';

    protected $guarded = [];
}
