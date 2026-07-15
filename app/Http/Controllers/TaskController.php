<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Http\Resources\TaskResource;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        Gate::authorize('viewAny', Task::class);

        $query = Task::with(['project', 'assignedUser']);

        // Filter by assigned user (for Staff role)
        if (auth()->user()->hasRole('Staff')) {
            $query->where('assigned_to', auth()->id());
        }

        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filter by project
        if ($request->has('project_id')) {
            $query->where('project_id', $request->project_id);
        }

        // Filter by assigned user
        if ($request->has('assigned_to')) {
            $query->where('assigned_to', $request->assigned_to);
        }

        // Filter by completion status
        if ($request->has('completed')) {
            $query->where('completed', $request->completed);
        }

        // Filter by deadline range
        if ($request->has('deadline_from')) {
            $query->whereDate('deadline', '>=', $request->deadline_from);
        }
        if ($request->has('deadline_to')) {
            $query->whereDate('deadline', '<=', $request->deadline_to);
        }

        // Sorting
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        // Pagination
        $perPage = $request->get('per_page', 15);
        $tasks = $query->paginate($perPage);

        return inertia('Tasks/Index', [
            'tasks' => $tasks,
            'filters' => $request->only(['search', 'project_id', 'assigned_to', 'completed', 'deadline_from', 'deadline_to', 'sort_by', 'sort_order', 'per_page'])
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        Gate::authorize('create', Task::class);
        
        // Get active projects for dropdown
        $projects = \App\Models\Project::where('is_active', true)
            ->with('category')
            ->orderBy('name')
            ->get(['id', 'uuid', 'name', 'category_id']);
        
        // Get active users for assignment dropdown
        $users = \App\Models\User::where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'uuid', 'name', 'email']);
        
        return inertia('Tasks/Create', [
            'projects' => $projects,
            'users' => $users
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTaskRequest $request)
    {
        Gate::authorize('create', Task::class);

        // Get project and assigned user for snapshot
        $project = \App\Models\Project::with('category')->findOrFail($request->project_id);
        $assignedUser = \App\Models\User::findOrFail($request->assigned_to);

        $data = [
            'uuid' => Str::uuid(),
            'project_id' => $request->project_id,
            'assigned_to' => $request->assigned_to,
            'title' => $request->title,
            'description' => $request->description,
            'deadline' => $request->deadline,
            'completed' => $request->completed ?? false,
            'metadata' => $request->metadata,
            // Historical Snapshot
            'project_snapshot' => [
                'id' => $project->id,
                'uuid' => $project->uuid,
                'name' => $project->name,
                'category_name' => $project->category->name ?? null,
            ],
            'assigned_snapshot' => [
                'id' => $assignedUser->id,
                'uuid' => $assignedUser->uuid,
                'name' => $assignedUser->name,
                'email' => $assignedUser->email,
            ],
        ];

        // Handle PDF upload
        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $filename = Str::uuid() . '_' . time() . '.pdf';
            $path = $file->storeAs('tasks/attachments', $filename, 'public');
            $data['attachment'] = $path;
        }

        $task = Task::create($data);

        return redirect()->route('tasks.index')
            ->with('success', 'Task created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, Task $task)
    {
        Gate::authorize('view', $task);

        $task->load(['project.category', 'assignedUser']);

        // Add attachment URL if attachment exists
        if ($task->attachment) {
            $task->attachment_url = route('tasks.attachment', $task->uuid);
        }

        return inertia('Tasks/Show', [
            'task' => $task
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Task $task)
    {
        Gate::authorize('update', $task);

        // Get active projects for dropdown
        $projects = \App\Models\Project::where('is_active', true)
            ->with('category')
            ->orderBy('name')
            ->get(['id', 'uuid', 'name', 'category_id']);
        
        // Get active users for assignment dropdown
        $users = \App\Models\User::where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'uuid', 'name', 'email']);

        // Add attachment URL if attachment exists
        if ($task->attachment) {
            $task->attachment_url = route('tasks.attachment', $task->uuid);
        }

        return inertia('Tasks/Edit', [
            'task' => $task->load(['project', 'assignedUser']),
            'projects' => $projects,
            'users' => $users
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTaskRequest $request, Task $task)
    {
        Gate::authorize('update', $task);

        $data = [
            'title' => $request->title,
            'description' => $request->description,
            'deadline' => $request->deadline,
            'completed' => $request->completed ?? $task->completed,
            'metadata' => $request->metadata,
        ];

        // Only allow project/assignee change for Admin/Manager
        if (auth()->user()->can('task-assign')) {
            if ($request->has('project_id') && $request->project_id != $task->project_id) {
                $project = \App\Models\Project::with('category')->findOrFail($request->project_id);
                $data['project_id'] = $request->project_id;
                $data['project_snapshot'] = [
                    'id' => $project->id,
                    'uuid' => $project->uuid,
                    'name' => $project->name,
                    'category_name' => $project->category->name ?? null,
                ];
            }

            if ($request->has('assigned_to') && $request->assigned_to != $task->assigned_to) {
                $assignedUser = \App\Models\User::findOrFail($request->assigned_to);
                $data['assigned_to'] = $request->assigned_to;
                $data['assigned_snapshot'] = [
                    'id' => $assignedUser->id,
                    'uuid' => $assignedUser->uuid,
                    'name' => $assignedUser->name,
                    'email' => $assignedUser->email,
                ];
            }
        }

        // Handle PDF upload
        if ($request->hasFile('attachment')) {
            // Delete old attachment
            if ($task->attachment && Storage::disk('public')->exists($task->attachment)) {
                Storage::disk('public')->delete($task->attachment);
            }

            $file = $request->file('attachment');
            $filename = Str::uuid() . '_' . time() . '.pdf';
            $path = $file->storeAs('tasks/attachments', $filename, 'public');
            $data['attachment'] = $path;
        }

        $task->update($data);

        return redirect()->route('tasks.index')
            ->with('success', 'Task updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task)
    {
        Gate::authorize('delete', $task);

        $task->delete();

        return redirect()->back()
            ->with('success', 'Task deleted successfully');
    }

    /**
     * Mark task as completed.
     */
    public function complete(Task $task)
    {
        Gate::authorize('complete', $task);

        $task->update(['completed' => true]);

        return redirect()->back()
            ->with('success', 'Task marked as completed');
    }

    /**
     * Restore soft deleted task.
     */
    public function restore($uuid)
    {
        Gate::authorize('restore', Task::class);

        $task = Task::onlyTrashed()->where('uuid', $uuid)->firstOrFail();
        $task->restore();

        return redirect()->back()
            ->with('success', 'Task restored successfully');
    }

    /**
     * Get trashed tasks.
     */
    public function trashed(Request $request)
    {
        Gate::authorize('viewAny', Task::class);

        $query = Task::onlyTrashed()->with(['project', 'assignedUser']);

        // Search in trashed
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Sorting
        $sortBy = $request->get('sort_by', 'deleted_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        // Pagination
        $perPage = $request->get('per_page', 15);
        $tasks = $query->paginate($perPage);

        return inertia('Tasks/Trashed', [
            'tasks' => $tasks,
            'filters' => $request->only(['search', 'sort_by', 'sort_order', 'per_page'])
        ]);
    }

    /**
     * View PDF attachment inline (not download).
     */
    public function viewAttachment($uuid)
    {
        $task = Task::where('uuid', $uuid)->firstOrFail();
        
        Gate::authorize('view', $task);

        if (!$task->attachment) {
            abort(404, 'No attachment found for this task.');
        }

        $filePath = storage_path('app/public/' . $task->attachment);

        if (!file_exists($filePath)) {
            abort(404, 'Attachment file not found on server.');
        }

        // Get file contents
        $fileContents = file_get_contents($filePath);
        $fileName = basename($task->attachment);

        // Return response with proper headers for inline display
        return response($fileContents, 200)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'inline; filename="' . $fileName . '"')
            ->header('Content-Transfer-Encoding', 'binary')
            ->header('Accept-Ranges', 'bytes')
            ->header('Cache-Control', 'public, must-revalidate, max-age=0')
            ->header('Pragma', 'public')
            ->header('Expires', 'Sat, 26 Jul 1997 05:00:00 GMT')
            ->header('Last-Modified', gmdate('D, d M Y H:i:s') . ' GMT');
    }
}
