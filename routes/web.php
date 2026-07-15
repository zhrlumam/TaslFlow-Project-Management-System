<?php

use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ExcelJobController;
use App\Http\Controllers\LandingPageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\UserController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// Landing Page - Public Access
Route::get('/', [LandingPageController::class, 'index'])->name('landing');

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard/Index', [
        'stats' => [
            'users' => \App\Models\User::count(),
            'roles' => \App\Models\Role::count(),
            'categories' => \App\Models\Category::count(),
            'projects' => \App\Models\Project::count(),
            'tasks' => \App\Models\Task::count(),
            'completed_tasks' => \App\Models\Task::where('completed', true)->count(),
            'pending_tasks' => \App\Models\Task::where('completed', false)->count(),
            'active_projects' => \App\Models\Project::where('is_active', true)->count(),
        ]
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // User Management
    Route::get('/users/trashed', [UserController::class, 'trashed'])->name('users.trashed');
    Route::post('/users/{uuid}/restore', [UserController::class, 'restore'])->name('users.restore');
    Route::resource('users', UserController::class);

    // Role Management
    Route::get('/roles/trashed', [RoleController::class, 'trashed'])->name('roles.trashed');
    Route::post('/roles/{uuid}/restore', [RoleController::class, 'restore'])->name('roles.restore');
    Route::resource('roles', RoleController::class);

    // Category Management
    Route::get('/categories/trashed', [CategoryController::class, 'trashed'])->name('categories.trashed');
    Route::post('/categories/{uuid}/restore', [CategoryController::class, 'restore'])->name('categories.restore');
    Route::resource('categories', CategoryController::class);

    // Project Management
    Route::get('/projects/trashed', [ProjectController::class, 'trashed'])->name('projects.trashed');
    Route::post('/projects/{uuid}/restore', [ProjectController::class, 'restore'])->name('projects.restore');
    Route::get('/projects/{uuid}/attachment', [ProjectController::class, 'viewAttachment'])->name('projects.attachment');
    Route::resource('projects', ProjectController::class);

    // Task Management
    Route::get('/tasks/trashed', [TaskController::class, 'trashed'])->name('tasks.trashed');
    Route::post('/tasks/{uuid}/restore', [TaskController::class, 'restore'])->name('tasks.restore');
    Route::post('/tasks/{task}/complete', [TaskController::class, 'complete'])->name('tasks.complete');
    Route::get('/tasks/{uuid}/attachment', [TaskController::class, 'viewAttachment'])->name('tasks.attachment');
    Route::resource('tasks', TaskController::class);

    // Audit Trail (Administrator + Manager)
    Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('audit-logs.index');
    Route::get('/audit-logs/{auditableType}/{auditableId}', [AuditLogController::class, 'show'])->name('audit-logs.show');

    // Reports - Excel Export & Import
    Route::get('/reports/export-excel', function () {
        return Inertia::render('Reports/ExportExcel');
    })->name('reports.export-excel');

    Route::get('/reports/import-excel', function () {
        return Inertia::render('Reports/ImportExcel');
    })->name('reports.import-excel');

    // Excel Job API routes
    Route::post('/excel-jobs/export', [ExcelJobController::class, 'export'])->name('excel-jobs.export');
    Route::post('/excel-jobs/import', [ExcelJobController::class, 'import'])->name('excel-jobs.import');
    Route::get('/excel-jobs/list', [ExcelJobController::class, 'jobsList'])->name('excel-jobs.list');
    Route::get('/excel-jobs/{uuid}/status', [ExcelJobController::class, 'status'])->name('excel-jobs.status');
    Route::get('/excel-jobs/{uuid}/download', [ExcelJobController::class, 'download'])->name('excel-jobs.download');
    Route::get('/excel-jobs/template/{type}', [ExcelJobController::class, 'downloadTemplate'])->name('excel-jobs.template');
});

require __DIR__.'/auth.php';
