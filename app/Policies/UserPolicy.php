<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('user-list');
    }

    public function view(User $user, User $model): bool
    {
        // Users can view their own profile, Admins/Managers can view all
        return $user->id === $model->id || $user->can('user-list');
    }

    public function create(User $user): bool
    {
        return $user->can('user-create');
    }

    public function update(User $user, User $model): bool
    {
        // Users can update own profile, editors need permission
        return $user->id === $model->id || $user->can('user-edit');
    }

    public function delete(User $user, User $model): bool
    {
        // Cannot delete yourself
        if ($user->id === $model->id) {
            return false;
        }
        return $user->can('user-delete');
    }

    public function restore(User $user, User $model): bool
    {
        return $user->can('user-delete');
    }

    public function forceDelete(User $user, User $model): bool
    {
        return $user->hasRole('Administrator');
    }
}
