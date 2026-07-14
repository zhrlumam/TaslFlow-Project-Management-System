<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class TaskResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'uuid' => $this->uuid,
            'project_id' => $this->project_id,
            'project' => new ProjectResource($this->whenLoaded('project')),
            'assigned_to' => $this->assigned_to,
            'assigned_user' => $this->when($this->relationLoaded('assignedUser'), function () {
                return [
                    'id' => $this->assignedUser->id,
                    'uuid' => $this->assignedUser->uuid,
                    'name' => $this->assignedUser->name,
                    'email' => $this->assignedUser->email,
                ];
            }),
            'title' => $this->title,
            'description' => $this->description,
            'attachment' => $this->attachment,
            'attachment_url' => $this->attachment ? Storage::disk('public')->url($this->attachment) : null,
            'deadline' => $this->deadline?->format('Y-m-d H:i:s'),
            'completed' => $this->completed,
            'metadata' => $this->metadata,
            // Historical Snapshots
            'project_snapshot' => $this->project_snapshot,
            'assigned_snapshot' => $this->assigned_snapshot,
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
            'deleted_at' => $this->deleted_at?->format('Y-m-d H:i:s'),
        ];
    }
}
