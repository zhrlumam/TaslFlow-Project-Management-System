<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\UpdateProjectRequest;
use App\Http\Resources\ProjectResource;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        Gate::authorize('viewAny', Project::class);

        $query = Project::with(['category', 'creator']);

        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filter by category
        if ($request->has('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Filter by status
        if ($request->has('is_active')) {
            $query->where('is_active', $request->is_active);
        }

        // Filter by date range
        if ($request->has('start_date_from')) {
            $query->whereDate('start_date', '>=', $request->start_date_from);
        }
        if ($request->has('start_date_to')) {
            $query->whereDate('start_date', '<=', $request->start_date_to);
        }

        // Filter by creator
        if ($request->has('created_by')) {
            $query->where('created_by', $request->created_by);
        }

        // Sorting
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        // Pagination
        $perPage = $request->get('per_page', 15);
        $projects = $query->paginate($perPage);

        return inertia('Projects/Index', [
            'projects' => $projects,
            'filters' => $request->only(['search', 'category_id', 'is_active', 'start_date_from', 'start_date_to', 'created_by', 'sort_by', 'sort_order', 'per_page'])
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        Gate::authorize('create', Project::class);
        
        // Get active categories for dropdown
        $categories = \App\Models\Category::where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'uuid', 'name']);
        
        return inertia('Projects/Create', [
            'categories' => $categories
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProjectRequest $request)
    {
        Gate::authorize('create', Project::class);

        $data = [
            'uuid' => Str::uuid(),
            'category_id' => $request->category_id,
            'created_by' => auth()->id(),
            'name' => $request->name,
            'description' => $request->description,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'metadata' => $request->metadata,
            'is_active' => $request->is_active ?? true,
        ];

        // Handle PDF upload
        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $filename = Str::uuid() . '_' . time() . '.pdf';
            $path = $file->storeAs('projects/attachments', $filename, 'public');
            $data['attachment'] = $path;
        }

        $project = Project::create($data);

        return redirect()->route('projects.index')
            ->with('success', 'Project created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, Project $project)
    {
        Gate::authorize('view', $project);

        $project->load(['category', 'creator']);

        // Add attachment URL if attachment exists
        if ($project->attachment) {
            $project->attachment_url = route('projects.attachment', $project->uuid);
        }

        // Load related tasks with pagination
        $tasks = $project->tasks()
            ->with(['assignedUser', 'project'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return inertia('Projects/Show', [
            'project' => $project,
            'tasks' => $tasks
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Project $project)
    {
        Gate::authorize('update', $project);

        // Get active categories for dropdown
        $categories = \App\Models\Category::where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'uuid', 'name']);

        // Add attachment URL if attachment exists
        if ($project->attachment) {
            $project->attachment_url = route('projects.attachment', $project->uuid);
        }

        return inertia('Projects/Edit', [
            'project' => $project->load(['category', 'creator']),
            'categories' => $categories
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProjectRequest $request, Project $project)
    {
        Gate::authorize('update', $project);

        $data = [
            'category_id' => $request->category_id,
            'name' => $request->name,
            'description' => $request->description,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'metadata' => $request->metadata,
            'is_active' => $request->is_active ?? $project->is_active,
        ];

        // Handle PDF upload
        if ($request->hasFile('attachment')) {
            // Delete old attachment
            if ($project->attachment && Storage::disk('public')->exists($project->attachment)) {
                Storage::disk('public')->delete($project->attachment);
            }

            $file = $request->file('attachment');
            $filename = Str::uuid() . '_' . time() . '.pdf';
            $path = $file->storeAs('projects/attachments', $filename, 'public');
            $data['attachment'] = $path;
        }

        $project->update($data);

        return redirect()->route('projects.index')
            ->with('success', 'Project updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Project $project)
    {
        Gate::authorize('delete', $project);

        $project->delete();

        return redirect()->back()
            ->with('success', 'Project deleted successfully');
    }

    /**
     * Restore soft deleted project.
     */
    public function restore($uuid)
    {
        Gate::authorize('restore', Project::class);

        $project = Project::onlyTrashed()->where('uuid', $uuid)->firstOrFail();
        $project->restore();

        return redirect()->back()
            ->with('success', 'Project restored successfully');
    }

    /**
     * Get trashed projects.
     */
    public function trashed(Request $request)
    {
        Gate::authorize('viewAny', Project::class);

        $query = Project::onlyTrashed()->with(['category', 'creator']);

        // Search in trashed
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Sorting
        $sortBy = $request->get('sort_by', 'deleted_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        // Pagination
        $perPage = $request->get('per_page', 15);
        $projects = $query->paginate($perPage);

        return inertia('Projects/Trashed', [
            'projects' => $projects,
            'filters' => $request->only(['search', 'sort_by', 'sort_order', 'per_page'])
        ]);
    }

    /**
     * View PDF attachment inline (not download).
     */
    public function viewAttachment($uuid)
    {
        $project = Project::where('uuid', $uuid)->firstOrFail();
        
        Gate::authorize('view', $project);

        if (!$project->attachment) {
            abort(404, 'No attachment found for this project.');
        }

        $filePath = storage_path('app/public/' . $project->attachment);

        if (!file_exists($filePath)) {
            abort(404, 'Attachment file not found on server.');
        }

        // Get file contents
        $fileContents = file_get_contents($filePath);
        $fileName = basename($project->attachment);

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
