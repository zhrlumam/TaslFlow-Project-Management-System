<?php

namespace App\Providers;

use App\Models\AuditLog;
use App\Models\Category;
use App\Models\ExcelJob;
use App\Models\Project;
use App\Models\Role;
use App\Models\Task;
use App\Models\User;
use App\Policies\AuditLogPolicy;
use App\Policies\CategoryPolicy;
use App\Policies\ExcelJobPolicy;
use App\Policies\ProjectPolicy;
use App\Policies\RolePolicy;
use App\Policies\TaskPolicy;
use App\Policies\UserPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     */
    protected $policies = [
        Category::class => CategoryPolicy::class,
        Project::class  => ProjectPolicy::class,
        Task::class     => TaskPolicy::class,
        User::class     => UserPolicy::class,
        Role::class     => RolePolicy::class,
        // AuditLog::class => AuditLogPolicy::class, // Disabled - using permission check in controller
        ExcelJob::class => ExcelJobPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();
    }
}
