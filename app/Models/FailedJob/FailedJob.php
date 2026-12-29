<?php

namespace App\Models\FailedJob;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * Class FailedJob
 *
 * Represents a failed queued job.
 *
 * @property int $id
 * @property string $uuid
 * @property string $connection
 * @property string $queue
 * @property string $payload
 * @property string $exception
 * @property Carbon $failed_at
 */
class FailedJob extends Model
{
    use HasFactory;

    public const TABLE = 'failed_jobs';
    protected $table = self::TABLE;
    protected $primaryKey = self::ID;
    public $timestamps = false;

    // Field constants
    public const ID = 'id';
    public const UUID = 'uuid';
    public const CONNECTION = 'connection';
    public const QUEUE = 'queue';
    public const PAYLOAD = 'payload';
    public const EXCEPTION = 'exception';
    public const FAILED_AT = 'failed_at';

    protected $fillable = [
        self::UUID,
        self::CONNECTION,
        self::QUEUE,
        self::PAYLOAD,
        self::EXCEPTION,
        self::FAILED_AT,
    ];

    protected $casts = [
        self::FAILED_AT => 'datetime',
    ];
}
