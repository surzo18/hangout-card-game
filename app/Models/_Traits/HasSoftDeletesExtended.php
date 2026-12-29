<?php

namespace App\Models\_Traits;

use Illuminate\Database\Eloquent\SoftDeletes;

trait HasSoftDeletesExtended
{
    use SoftDeletes;

    public const DELETED_AT = 'deleted_at';
}
