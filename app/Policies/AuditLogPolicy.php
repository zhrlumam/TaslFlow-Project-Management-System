<?php

namespace App\Policies;

use App\Models\AuditLog;
use App\Models\User;

class AuditLogPolicy
{
    /**
     * Administrator and Manager can view audit logs.
     */
    public function viewAny(User $user): bool
    {
        // Allow Administrator role OR audit-view permission
        return $user->hasRole('Administrator') || $user->can('audit-view');
    }

    /**
     * View a specific audit log entry.
     */
    public function view(User $user, AuditLog $auditLog): bool
    {
        // Allow Administrator role OR audit-view permission
        return $user->hasRole('Administrator') || $user->can('audit-view');
    }

    /**
     * Audit logs are read-only — no create.
     */
    public function create(User $user): bool
    {
        return false;
    }

    /**
     * Audit logs are immutable — no update.
     */
    public function update(User $user, AuditLog $auditLog): bool
    {
        return false;
    }

    /**
     * Only Administrator can delete audit logs.
     */
    public function delete(User $user, AuditLog $auditLog): bool
    {
        return $user->hasRole('Administrator');
    }
}
