<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;

class TaskPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->can('task-list');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Task $task): bool
    {
        // Staff can only view their own tasks
        if ($user->hasRole('Staff')) {
            return $task->assigned_to === $user->id && $user->can('task-view');
        }

        return $user->can('task-view');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->can('task-create');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Task $task): bool
    {
        // Staff can only update their own tasks
        if ($user->hasRole('Staff')) {
            return $task->assigned_to === $user->id && $user->can('task-edit');
        }

        return $user->can('task-edit');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Task $task): bool
    {
        return $user->can('task-delete');
    }

    /**
     * Determine whether the user can complete the task.
     */
    public function complete(User $user, Task $task): bool
    {
        // Staff can complete their own tasks
        if ($user->hasRole('Staff')) {
            return $task->assigned_to === $user->id && $user->can('task-complete');
        }

        return $user->can('task-complete');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user): bool
    {
        return $user->can('task-delete'); // Administrator only
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Task $task): bool
    {
        return $user->hasRole('Administrator');
    }
}
