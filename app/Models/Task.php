<?php

namespace App\Models;

use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Task extends Model
{
    use HasFactory, HasUuids, SoftDeletes, Auditable;

    protected $fillable = [
        'project_id',
        'assigned_to',
        'title',
        'description',
        'attachment',
        'deadline',
        'completed',
        'metadata',
        'project_snapshot',
        'assigned_snapshot',
    ];

    protected $casts = [
        'deadline' => 'datetime',
        'completed' => 'boolean',
        'metadata' => 'array',
        'project_snapshot' => 'array',
        'assigned_snapshot' => 'array',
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
     * Relationship: Task belongs to Project
     */
    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    /**
     * Relationship: Task belongs to User (Assignee)
     */
    public function assignedUser()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }
}
