<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExcelJob extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'uuid',
        'type',
        'model_type',
        'file_name',
        'file_path',
        'status',
        'error_message',
        'user_id',
    ];

    /**
     * Get the columns that should receive a unique identifier.
     */
    public function uniqueIds(): array
    {
        return ['uuid'];
    }

    /**
     * Get the route key for the model.
     */
    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    /**
     * Relationship: ExcelJob belongs to User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
