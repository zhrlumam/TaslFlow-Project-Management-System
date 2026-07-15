<?php

namespace App\Jobs;

use App\Models\ExcelJob;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\IOFactory;

class ProcessExcelImport implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public function __construct(
        protected ExcelJob $excelJob
    ) {}

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $this->excelJob->update(['status' => 'processing']);

        try {
            $filePath  = storage_path('app/' . $this->excelJob->file_path);
            $modelType = $this->excelJob->model_type;

            if (!file_exists($filePath)) {
                throw new \Exception('Upload file not found at path: ' . $filePath);
            }

            $spreadsheet = IOFactory::load($filePath);
            $sheet       = $spreadsheet->getActiveSheet();
            $rows        = $sheet->toArray(null, true, true, true);

            if (count($rows) < 2) {
                throw new \Exception('File has no data rows (only header or empty).');
            }

            // First row = headers
            $headers = array_map('trim', array_values($rows[array_key_first($rows)]));
            array_shift($rows);

            $errors      = [];
            $successCount = 0;

            DB::beginTransaction();

            foreach ($rows as $rowNum => $row) {
                $actualRow   = $rowNum; // 1-based worksheet row
                $rowData     = array_combine($headers, array_values($row));

                try {
                    $this->importRow($modelType, $rowData, $actualRow);
                    $successCount++;
                } catch (\Throwable $e) {
                    $errors[] = "Row {$actualRow}: " . $e->getMessage();
                }
            }

            DB::commit();

            $summary = [
                'success_count' => $successCount,
                'error_count'   => count($errors),
                'errors'        => $errors,
            ];

            $this->excelJob->update([
                'status'        => count($errors) > 0 && $successCount === 0 ? 'failed' : 'completed',
                'error_message' => count($errors) > 0 ? json_encode($summary) : null,
            ]);

        } catch (\Throwable $e) {
            DB::rollBack();
            $this->excelJob->update([
                'status'        => 'failed',
                'error_message' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Handle job failure.
     */
    public function failed(\Throwable $exception): void
    {
        $this->excelJob->update([
            'status'        => 'failed',
            'error_message' => $exception->getMessage(),
        ]);
    }

    /**
     * Import a single row depending on model type.
     */
    private function importRow(string $modelType, array $row, int $rowNum): void
    {
        match ($modelType) {
            'Category' => $this->importCategory($row, $rowNum),
            'Project'  => $this->importProject($row, $rowNum),
            'Task'     => $this->importTask($row, $rowNum),
            default    => throw new \Exception("Unsupported model type: {$modelType}"),
        };
    }

    /**
     * Import a Category row.
     */
    private function importCategory(array $row, int $rowNum): void
    {
        $name = trim($row['Name'] ?? $row['name'] ?? '');

        if (empty($name)) {
            throw new \Exception("Column 'Name' is required.");
        }

        \App\Models\Category::create([
            'name'        => $name,
            'description' => trim($row['Description'] ?? $row['description'] ?? ''),
            'is_active'   => $this->parseBool($row['Status'] ?? $row['is_active'] ?? 'Active'),
        ]);
    }

    /**
     * Import a Project row.
     */
    private function importProject(array $row, int $rowNum): void
    {
        $name      = trim($row['Project Name'] ?? $row['name'] ?? '');
        $startDate = trim($row['Start Date'] ?? $row['start_date'] ?? '');
        $endDate   = trim($row['End Date'] ?? $row['end_date'] ?? '');

        if (empty($name)) {
            throw new \Exception("Column 'Project Name' is required.");
        }
        if (empty($startDate)) {
            throw new \Exception("Column 'Start Date' is required.");
        }
        if (empty($endDate)) {
            throw new \Exception("Column 'End Date' is required.");
        }
        if (!$this->isValidDate($startDate)) {
            throw new \Exception("'Start Date' has invalid format (expected Y-m-d): {$startDate}");
        }
        if (!$this->isValidDate($endDate)) {
            throw new \Exception("'End Date' has invalid format (expected Y-m-d): {$endDate}");
        }

        // Resolve category
        $categoryName = trim($row['Category'] ?? $row['category'] ?? '');
        $categoryId   = null;
        if (!empty($categoryName)) {
            $cat = \App\Models\Category::where('name', $categoryName)->first();
            if (!$cat) {
                throw new \Exception("Category '{$categoryName}' not found.");
            }
            $categoryId = $cat->id;
        }

        // Get current authenticated user as creator
        $createdBy = auth()->id() ?? 1; // Fallback to admin user id

        \App\Models\Project::create([
            'name'        => $name,
            'description' => trim($row['Description'] ?? $row['description'] ?? ''),
            'category_id' => $categoryId,
            'created_by'  => $createdBy,
            'start_date'  => $startDate,
            'end_date'    => $endDate,
            'is_active'   => $this->parseBool($row['Status'] ?? $row['is_active'] ?? 'Active'),
        ]);
    }

    /**
     * Import a Task row.
     */
    private function importTask(array $row, int $rowNum): void
    {
        $title       = trim($row['Task Title'] ?? $row['title'] ?? '');
        $projectName = trim($row['Project'] ?? $row['project'] ?? '');
        $assignedTo  = trim($row['Assigned To'] ?? $row['assigned_to'] ?? '');

        if (empty($title)) {
            throw new \Exception("Column 'Task Title' is required.");
        }
        if (empty($projectName)) {
            throw new \Exception("Column 'Project' is required.");
        }
        if (empty($assignedTo)) {
            throw new \Exception("Column 'Assigned To' is required (use email or name).");
        }

        // Resolve project
        $project = \App\Models\Project::where('name', $projectName)->first();
        if (!$project) {
            throw new \Exception("Project '{$projectName}' not found.");
        }

        // Resolve assigned user by email or name
        $user = \App\Models\User::where('email', $assignedTo)
            ->orWhere('name', $assignedTo)
            ->first();
        
        if (!$user) {
            throw new \Exception("User '{$assignedTo}' not found. Use email or name.");
        }

        // Validate deadline
        $deadline = trim($row['Deadline'] ?? $row['deadline'] ?? '');
        if (empty($deadline)) {
            throw new \Exception("Column 'Deadline' is required.");
        }
        if (!$this->isValidDate($deadline)) {
            throw new \Exception("'Deadline' has invalid format (expected Y-m-d): {$deadline}");
        }

        // Create task with all required fields
        \App\Models\Task::create([
            'project_id'  => $project->id,
            'assigned_to' => $user->id,
            'title'       => $title,
            'description' => trim($row['Description'] ?? $row['description'] ?? ''),
            'deadline'    => $deadline,
            'completed'   => $this->parseBool($row['Completed'] ?? $row['completed'] ?? 'Pending'),
            // Historical snapshots
            'project_snapshot' => [
                'id' => $project->id,
                'uuid' => $project->uuid,
                'name' => $project->name,
                'category_name' => $project->category->name ?? null,
            ],
            'assigned_snapshot' => [
                'id' => $user->id,
                'uuid' => $user->uuid,
                'name' => $user->name,
                'email' => $user->email,
            ],
        ]);
    }

    /**
     * Parse boolean from string value.
     */
    private function parseBool(string $value): bool
    {
        return in_array(strtolower(trim($value)), ['1', 'true', 'yes', 'active', 'completed']);
    }

    /**
     * Check if date string is valid Y-m-d format.
     */
    private function isValidDate(string $date): bool
    {
        if (empty($date)) return false;
        $d = \DateTime::createFromFormat('Y-m-d', $date);
        return $d && $d->format('Y-m-d') === $date;
    }
}
