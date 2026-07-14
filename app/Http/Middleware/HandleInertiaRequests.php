<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that is loaded on the first page visit.
     */
    protected $rootView = 'app';

    /**
     * Determine the current asset version.
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        $user = $request->user();

        // Build permissions array once
        $permissions = $user
            ? $user->getAllPermissions()->pluck('name')->toArray()
            : [];

        $roleName = $user?->roles?->first()?->name ?? null;

        return [
            ...parent::share($request),

            // Auth user + role + permissions for frontend helper
            'auth' => [
                'user'        => $user ? [
                    'id'    => $user->id,
                    'uuid'  => $user->uuid,
                    'name'  => $user->name,
                    'email' => $user->email,
                ] : null,
                'role'        => $roleName,
                'permissions' => $permissions,
            ],

            // Permission-based access control
            // Role is just for grouping - actual access determined by permissions
            // Administrator gets all permissions via seeder
            'can' => $user ? [
                // Category
                'category_list'   => $user->hasRole('Administrator') || $user->can('category-list'),
                'category_create' => $user->hasRole('Administrator') || $user->can('category-create'),
                'category_edit'   => $user->hasRole('Administrator') || $user->can('category-edit'),
                'category_delete' => $user->hasRole('Administrator') || $user->can('category-delete'),

                // Project
                'project_list'    => $user->hasRole('Administrator') || $user->can('project-list'),
                'project_create'  => $user->hasRole('Administrator') || $user->can('project-create'),
                'project_edit'    => $user->hasRole('Administrator') || $user->can('project-edit'),
                'project_delete'  => $user->hasRole('Administrator') || $user->can('project-delete'),

                // Task
                'task_list'       => $user->hasRole('Administrator') || $user->can('task-list'),
                'task_create'     => $user->hasRole('Administrator') || $user->can('task-create'),
                'task_edit'       => $user->hasRole('Administrator') || $user->can('task-edit'),
                'task_delete'     => $user->hasRole('Administrator') || $user->can('task-delete'),
                'task_complete'   => $user->hasRole('Administrator') || $user->can('task-complete'),

                // User
                'user_list'       => $user->hasRole('Administrator') || $user->can('user-list'),
                'user_create'     => $user->hasRole('Administrator') || $user->can('user-create'),
                'user_edit'       => $user->hasRole('Administrator') || $user->can('user-edit'),
                'user_delete'     => $user->hasRole('Administrator') || $user->can('user-delete'),

                // Role
                'role_list'       => $user->hasRole('Administrator') || $user->can('role-list'),
                'role_create'     => $user->hasRole('Administrator') || $user->can('role-create'),
                'role_edit'       => $user->hasRole('Administrator') || $user->can('role-edit'),
                'role_delete'     => $user->hasRole('Administrator') || $user->can('role-delete'),

                // Reports & Audit
                'audit_view'      => $user->hasRole('Administrator') || $user->can('audit-view'),
                'report_view'     => $user->hasRole('Administrator') || $user->can('audit-view'),
                'excel_export'    => $user->hasRole('Administrator') || $user->can('excel-export'),
                'excel_import'    => $user->hasRole('Administrator') || $user->can('excel-import'),
            ] : [],

            // Flash messages
            'flash' => [
                'success' => fn () => $request->session()->get('success'),
                'error'   => fn () => $request->session()->get('error'),
                'warning' => fn () => $request->session()->get('warning'),
                'info'    => fn () => $request->session()->get('info'),
            ],
        ];
    }
}
