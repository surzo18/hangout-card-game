<?php

namespace App\Models\Setting;

use App\Models\_Traits\HasSoftDeletesExtended;
use App\Models\_Traits\HasTimestampsExtended;
use App\Support\Enums\SettingType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Setting
 *
 * Represents a key-value configuration entry.
 *
 * @property int $id
 * @property string $key
 * @property string $type
 * @property string|null $value
 * @property string|null $group
 * @property string|null $label
 * @property string|null $description
 */
class Setting extends Model
{
    use HasFactory, HasSoftDeletesExtended, HasTimestampsExtended;

    public const TABLE = 'settings';

    protected $table = self::TABLE;

    // --- Field Constants ---
    public const ID = 'id';
    public const KEY = 'key';
    public const TYPE = 'type';
    public const VALUE = 'value';
    public const GROUP = 'group';
    public const LABEL = 'label';
    public const DESCRIPTION = 'description';

    protected $fillable = [
        self::KEY,
        self::TYPE,
        self::VALUE,
        self::GROUP,
        self::LABEL,
        self::DESCRIPTION,
    ];

    protected $casts = [
        self::TYPE => SettingType::class,
        self::VALUE => 'string',
    ];
}
