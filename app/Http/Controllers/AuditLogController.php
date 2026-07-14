<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class AuditLogController extends Controller
{
    /**
     * Display a listing of audit logs.
     */
    public function index(Request $request)
    {
        // Permission-based access control
        abort_unless(
            auth()->user()->can('audit-view'),
            403,
            'Anda tidak memiliki akses untuk melihat Audit Trail. Permission yang diperlukan: audit-view'
        );

        $query = AuditLog::with('user');

        // Filter by event type
        if ($request->has('event')) {
            $query->where('event', $request->event);
        }

        // Filter by auditable type (model)
        if ($request->has('auditable_type')) {
            $query->where('auditable_type', 'like', '%' . $request->auditable_type . '%');
        }

        // Filter by user
        if ($request->has('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        // Filter by date range
        if ($request->has('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->has('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('auditable_type', 'like', "%{$search}%")
                  ->orWhere('event', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($userQuery) use ($search) {
                      $userQuery->where('name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        // Sorting
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        // Pagination
        $perPage = $request->get('per_page', 15);
        $logs = $query->paginate($perPage);

        return inertia('AuditLogs/Index', [
            'logs' => $logs,
            'filters' => $request->only(['search', 'event', 'auditable_type', 'user_id', 'date_from', 'date_to', 'sort_by', 'sort_order', 'per_page'])
        ]);
    }

    /**
     * Get audit logs for specific model.
     */
    public function show($auditableType, $auditableId)
    {
        // Permission-based access control
        abort_unless(
            auth()->user()->can('audit-view'),
            403,
            'Anda tidak memiliki akses untuk melihat detail audit log. Permission yang diperlukan: audit-view'
        );

        $modelClass = 'App\\Models\\' . $auditableType;
        
        if (!class_exists($modelClass)) {
            abort(404, 'Invalid model type');
        }

        $logs = AuditLog::with('user')
            ->where('auditable_type', $modelClass)
            ->where('auditable_id', $auditableId)
            ->orderBy('created_at', 'desc')
            ->get();

        return inertia('AuditLogs/Show', [
            'logs' => $logs,
            'auditable_type' => $auditableType,
            'auditable_id' => $auditableId
        ]);
    }
}
