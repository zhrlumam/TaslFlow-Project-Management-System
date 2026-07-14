<?php

namespace App\Models;

use Spatie\Permission\Models\Role as SpatieRole;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\Auditable;

class Role extends SpatieRole
{
    use HasUuids, SoftDeletes, Auditable;

    /**
     * The primary key type.
     */
    protected $keyType = 'int';

    /**
     * Whether the primary key is auto-incrementing.
     * Keep true so Spatie internal joins still work with bigint id.
     */
    public $incrementing = true;

    protected $fillable = [
        'name',
        'guard_name',
        'uuid',
        'description',
    ];

    /**
     * Get the columns that should receive a unique identifier.
     * Only uuid column gets UUID – primary key (id) stays bigint auto-increment.
     */
    public function uniqueIds(): array
    {
        return ['uuid'];
    }

    /**
     * Use UUID for route model binding, not the numeric id.
     */
    public function getRouteKeyName(): string
    {
        return 'uuid';
    }
}
