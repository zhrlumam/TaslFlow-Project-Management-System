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
     * Download Excel import template.
     */
    public function downloadTemplate(Request $request, string $type)
    {
        $this->authorizeExcelImport($request);

        // Validate type
        if (!in_array($type, ['Category', 'Project', 'Task'])) {
            abort(404, 'Invalid template type');
        }

        $templates = [
            'Category' => [
                'filename' => 'Category_Import_Template.xlsx',
                'headers' => ['Name', 'Description', 'Status'],
                'sample' => [
                    ['Web Development', 'Website and web application projects', 'Active'],
                    ['Mobile App', 'Mobile application development', 'Active'],
                    ['Marketing', 'Marketing campaigns and content', 'Active'],
                ]
            ],
            'Project' => [
                'filename' => 'Project_Import_Template.xlsx',
                'headers' => ['Project Name', 'Description', 'Category', 'Start Date', 'End Date', 'Status'],
                'sample' => [
                    ['Company Website', 'Build new company website', 'Web Development', '2026-01-01', '2026-12-31', 'Active'],
                    ['Mobile App V2', 'Version 2 of mobile app', 'Mobile App', '2026-02-01', '2026-11-30', 'Active'],
                    ['SEO Campaign', 'Improve SEO ranking', 'Marketing', '2026-03-01', '2026-09-30', 'Active'],
                ]
            ],
            'Task' => [
                'filename' => 'Task_Import_Template.xlsx',
                'headers' => ['Task Title', 'Description', 'Project', 'Assigned To', 'Deadline', 'Completed'],
                'sample' => [
                    ['Design Homepage', 'Create homepage design mockup', 'Company Website', 'admin@taskflow.com', '2026-08-01', 'Pending'],
                    ['Setup Database', 'Configure production database', 'Company Website', 'manager@taskflow.com', '2026-07-20', 'Pending'],
                    ['Create Login Screen', 'Design and implement login', 'Mobile App V2', 'staff@taskflow.com', '2026-08-15', 'Pending'],
                ]
            ]
        ];

        $template = $templates[$type];

        // Create spreadsheet
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Set headers with styling
        $headerStyle = [
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'startColor' => ['rgb' => '4472C4']],
            'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER],
        ];

        $col = 'A';
        foreach ($template['headers'] as $header) {
            $sheet->setCellValue($col . '1', $header);
            $sheet->getStyle($col . '1')->applyFromArray($headerStyle);
            $sheet->getColumnDimension($col)->setWidth(20);
            $col++;
        }

        // Add sample data
        $row = 2;
        foreach ($template['sample'] as $data) {
            $col = 'A';
            foreach ($data as $value) {
                $sheet->setCellValue($col . $row, $value);
                $col++;
            }
            $row++;
        }

        // Auto-size columns
        foreach (range('A', $col) as $columnID) {
            $sheet->getColumnDimension($columnID)->setAutoSize(true);
        }

        // Create writer
        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);

        // Output to browser
        $filename = $template['filename'];
        
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
        exit;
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
