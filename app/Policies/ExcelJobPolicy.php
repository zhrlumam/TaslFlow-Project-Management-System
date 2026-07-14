<?php

namespace App\Policies;

use App\Models\User;

class ExcelJobPolicy
{
    /**
     * Only users with audit-view permission can view reports/jobs.
     */
    public function viewAny(User $user): bool
    {
        return $user->can('audit-view');
    }

    /**
     * Only users with excel-export permission can export.
     */
    public function create(User $user): bool
    {
        return $user->can('excel-export') || $user->can('excel-import');
    }

    /**
     * Export Excel.
     */
    public function export(User $user): bool
    {
        return $user->can('excel-export');
    }

    /**
     * Import Excel.
     */
    public function import(User $user): bool
    {
        return $user->can('excel-import');
    }
}
