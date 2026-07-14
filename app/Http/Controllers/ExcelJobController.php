<?php

namespace App\Http\Controllers;

use App\Jobs\ProcessExcelExport;
use App\Jobs\ProcessExcelImport;
use App\Models\ExcelJob;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class ExcelJobController extends Controller
{
    /**
     * Display export/import history list.
     */
    public function index(Request $request)
    {
        $this->authorizeReportAccess($request);

        $jobs = ExcelJob::with('user')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(15);

        return Inertia::render('Reports/ExcelJobs', [
            'jobs' => $jobs,
        ]);
    }

    /**
     * Dispatch an Excel Export job.
     */
    public function export(Request $request)
    {
        $this->authorizeExcelExport($request);

        $validated = $request->validate([
            'model_type' => ['required', 'in:Category,Project,Task,User'],
            'columns'    => ['required', 'array', 'min:1'],
            'columns.*'  => ['required', 'string'],
        ]);

        // Store metadata in file_name temporarily to pass to the job
        $meta = json_encode([
            'columns' => $validated['columns'],
        ]);

        $job = ExcelJob::create([
            'type'       => 'export',
            'model_type' => $validated['model_type'],
            'file_name'  => $meta,
            'file_path'  => null,
            'status'     => 'pending',
            'user_id'    => $request->user()->id,
        ]);

        ProcessExcelExport::dispatch($job);

        return back()->with('success', 'Export job queued. You can download it once status is Completed.');
    }

    /**
     * Handle Excel Import upload and dispatch job.
     */
    public function import(Request $request)
    {
        $this->authorizeExcelImport($request);

        $validated = $request->validate([
            'file'       => ['required', 'file', 'mimes:xlsx,xls', 'max:10240'],
            'model_type' => ['required', 'in:Category,Project,Task'],
        ]);

        $file     = $request->file('file');
        $fileName = $file->getClientOriginalName();
        $filePath = $file->storeAs('imports', uniqid('import_') . '_' . $fileName);

        $job = ExcelJob::create([
            'type'       => 'import',
            'model_type' => $validated['model_type'],
            'file_name'  => $fileName,
            'file_path'  => $filePath,
            'status'     => 'pending',
            'user_id'    => $request->user()->id,
        ]);

        ProcessExcelImport::dispatch($job);

        return back()->with('success', 'Import job queued. Check the job status for results.');
    }

    /**
     * Return JSON status of a job (for polling).
     */
    public function status(Request $request, string $uuid)
    {
        $job = ExcelJob::where('uuid', $uuid)
            ->where('user_id', $request->user()->id)
            ->firstOrFail();

        $errors = null;
        if ($job->status === 'completed' || $job->status === 'failed') {
            if ($job->type === 'import' && $job->error_message) {
                $decoded = json_decode($job->error_message, true);
                $errors  = $decoded ?: $job->error_message;
            }
        }

        return response()->json([
            'uuid'           => $job->uuid,
            'type'           => $job->type,
            'model_type'     => $job->model_type,
            'status'         => $job->status,
            'file_name'      => $job->type === 'export' ? $job->file_name : null,
            'error_message'  => $errors,
            'can_download'   => $job->status === 'completed' && $job->type === 'export',
            'created_at'     => $job->created_at?->diffForHumans(),
        ]);
    }

    /**
     * Download exported Excel file.
     */
    public function download(Request $request, string $uuid)
    {
        $job = ExcelJob::where('uuid', $uuid)
            ->where('user_id', $request->user()->id)
            ->where('type', 'export')
            ->where('status', 'completed')
            ->firstOrFail();

        $localPath = storage_path('app/' . $job->file_path);

        if (!file_exists($localPath)) {
            abort(404, 'Export file not found. It may have been deleted.');
        }

        return response()->download($localPath, $job->file_name);
    }

    /**
     * Return list of jobs (latest 20) as JSON for polling history.
     */
    public function jobsList(Request $request)
    {
        $this->authorizeReportAccess($request);

        $jobs = ExcelJob::where('user_id', $request->user()->id)
            ->latest()
            ->take(20)
            ->get()
            ->map(function ($job) {
                return [
                    'uuid'        => $job->uuid,
                    'type'        => $job->type,
                    'model_type'  => $job->model_type,
                    'status'      => $job->status,
                    'file_name'   => $job->type === 'export' ? $job->file_name : $job->file_name,
                    'error'       => $job->error_message,
                    'can_download'=> $job->status === 'completed' && $job->type === 'export',
                    'created_at'  => $job->created_at?->format('Y-m-d H:i:s'),
                    'human_time'  => $job->created_at?->diffForHumans(),
                ];
            });

        return response()->json($jobs);
    }

    /**
     * Authorize report-view access.
     * Permission-based: Administrator has this permission via seeder
     */
    private function authorizeReportAccess(Request $request): void
    {
        if (!$request->user()?->can('audit-view')) {
            abort(403, 'Anda tidak memiliki izin untuk mengakses Reports. Diperlukan permission: audit-view');
        }
    }

    /**
     * Authorize excel-export access.
     * Permission-based: Administrator has this permission via seeder
     */
    private function authorizeExcelExport(Request $request): void
    {
        if (!$request->user()?->can('excel-export')) {
            abort(403, 'Anda tidak memiliki izin untuk export Excel. Diperlukan permission: excel-export');
        }
    }

    /**
     * Authorize excel-import access.
     * Permission-based: Administrator has this permission via seeder
     */
    private function authorizeExcelImport(Request $request): void
    {
        if (!$request->user()?->can('excel-import')) {
            abort(403, 'Anda tidak memiliki izin untuk import Excel. Diperlukan permission: excel-import');
        }
    }
}
