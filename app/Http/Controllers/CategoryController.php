<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        Gate::authorize('viewAny', Category::class);

        $query = Category::query();

        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->has('is_active')) {
            $query->where('is_active', $request->is_active);
        }

        // Filter by date range
        if ($request->has('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->has('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        // Sorting
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        // Pagination
        $perPage = $request->get('per_page', 15);
        $categories = $query->paginate($perPage);

        return inertia('Categories/Index', [
            'categories' => $categories,
            'filters' => $request->only(['search', 'is_active', 'date_from', 'date_to', 'sort_by', 'sort_order', 'per_page'])
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        Gate::authorize('create', Category::class);
        
        return inertia('Categories/Create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCategoryRequest $request)
    {
        Gate::authorize('create', Category::class);

        $category = Category::create([
            'uuid' => Str::uuid(),
            'name' => $request->name,
            'description' => $request->description,
            'metadata' => $request->metadata,
            'is_active' => $request->is_active ?? true,
        ]);

        return redirect()->route('categories.index')
            ->with('success', 'Category created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, Category $category)
    {
        Gate::authorize('view', $category);

        // Load related projects with pagination
        $projects = $category->projects()
            ->with(['category'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return inertia('Categories/Show', [
            'category' => $category,
            'projects' => $projects
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        Gate::authorize('update', $category);

        return inertia('Categories/Edit', [
            'category' => $category
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCategoryRequest $request, Category $category)
    {
        Gate::authorize('update', $category);

        $category->update([
            'name' => $request->name,
            'description' => $request->description,
            'metadata' => $request->metadata,
            'is_active' => $request->is_active ?? $category->is_active,
        ]);

        return redirect()->route('categories.index')
            ->with('success', 'Category updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        Gate::authorize('delete', $category);

        $category->delete();

        return redirect()->back()
            ->with('success', 'Category deleted successfully');
    }

    /**
     * Restore soft deleted category.
     */
    public function restore($uuid)
    {
        Gate::authorize('restore', Category::class);

        $category = Category::onlyTrashed()->where('uuid', $uuid)->firstOrFail();
        $category->restore();

        return redirect()->back()
            ->with('success', 'Category restored successfully');
    }

    /**
     * Get trashed categories.
     */
    public function trashed(Request $request)
    {
        Gate::authorize('viewAny', Category::class);

        $query = Category::onlyTrashed();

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
        $categories = $query->paginate($perPage);

        return inertia('Categories/Trashed', [
            'categories' => $categories,
            'filters' => $request->only(['search', 'sort_by', 'sort_order', 'per_page'])
        ]);
    }
}
