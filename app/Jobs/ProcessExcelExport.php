<?php

namespace App\Jobs;

use App\Models\ExcelJob;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class ProcessExcelExport implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Number of times the job may be attempted.
     */
    public int $tries = 3;

    /**
     * The ExcelJob model instance.
     */
    public function __construct(
        protected ExcelJob $excelJob
    ) {}

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        // Update job status to processing
        $this->excelJob->update(['status' => 'processing']);

        try {
            $modelType = $this->excelJob->model_type;
            $columns   = json_decode($this->excelJob->file_name, true)['columns'] ?? [];
            $modelClass = 'App\\Models\\' . $modelType;

            if (!class_exists($modelClass)) {
                throw new \Exception("Model '{$modelType}' not found.");
            }

            // Fetch data with eager loading to avoid N+1 queries
            $records = match ($modelType) {
                'Category' => $modelClass::all(),
                'Project'  => $modelClass::with('category')->get(),
                'Task'     => $modelClass::with(['project', 'assignedUser'])->get(),
                'User'     => $modelClass::with('roles')->get(),
                default    => $modelClass::all(),
            };

            // Build spreadsheet
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();
            $sheet->setTitle($modelType . 's');

            // Define available columns per model
            $availableColumns = $this->getAvailableColumns($modelType);
            $selectedColumns  = empty($columns)
                ? array_keys($availableColumns)
                : array_intersect(array_keys($availableColumns), $columns);

            // Header row
            $colIndex = 1;
            foreach ($selectedColumns as $col) {
                $cell = $this->columnLetter($colIndex) . '1';
                $sheet->setCellValue($cell, $availableColumns[$col] ?? $col);
                $sheet->getStyle($cell)->applyFromArray([
                    'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => '3B82F6'],
                    ],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ]);
                $sheet->getColumnDimension($this->columnLetter($colIndex))->setAutoSize(true);
                $colIndex++;
            }

            // Data rows
            $rowIndex = 2;
            foreach ($records as $record) {
                $colIndex = 1;
                foreach ($selectedColumns as $col) {
                    $value = $this->resolveColumnValue($record, $col);
                    $sheet->setCellValue($this->columnLetter($colIndex) . $rowIndex, $value);
                    $colIndex++;
                }
                $rowIndex++;
            }

            // Auto-filter header
            $lastCol = $this->columnLetter(count($selectedColumns));
            $sheet->setAutoFilter("A1:{$lastCol}1");

            // Save to storage
            $fileName  = strtolower($modelType) . '_export_' . date('Ymd_His') . '.xlsx';
            $filePath  = 'exports/' . $fileName;
            $localPath = storage_path('app/' . $filePath);

            // Ensure directory exists
            if (!is_dir(dirname($localPath))) {
                mkdir(dirname($localPath), 0755, true);
            }

            $writer = new Xlsx($spreadsheet);
            $writer->save($localPath);

            // Update job as completed
            $this->excelJob->update([
                'status'    => 'completed',
                'file_path' => $filePath,
                'file_name' => $fileName,
            ]);

        } catch (\Throwable $e) {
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
     * Get column definitions per model type.
     */
    private function getAvailableColumns(string $modelType): array
    {
        return match ($modelType) {
            'Category' => [
                'name'        => 'Name',
                'description' => 'Description',
                'is_active'   => 'Status',
                'created_at'  => 'Created At',
            ],
            'Project' => [
                'name'        => 'Project Name',
                'category'    => 'Category',
                'description' => 'Description',
                'start_date'  => 'Start Date',
                'end_date'    => 'End Date',
                'is_active'   => 'Status',
                'created_at'  => 'Created At',
            ],
            'Task' => [
                'title'       => 'Task Title',
                'project'     => 'Project',
                'assigned_to' => 'Assigned To',
                'description' => 'Description',
                'deadline'    => 'Deadline',
                'completed'   => 'Completed',
                'created_at'  => 'Created At',
            ],
            'User' => [
                'name'       => 'Name',
                'email'      => 'Email',
                'role'       => 'Role',
                'phone'      => 'Phone',
                'is_active'  => 'Status',
                'created_at' => 'Created At',
            ],
            default => [],
        };
    }

    /**
     * Resolve column value from record, supporting relations.
     */
    private function resolveColumnValue($record, string $col): string
    {
        return match ($col) {
            'category'    => $record->category?->name ?? '-',
            'project'     => $record->project?->name ?? ($record->project_snapshot['name'] ?? '-'),
            'assigned_to' => $record->assignedUser?->name ?? ($record->assigned_snapshot['name'] ?? '-'),
            'role'        => $record->roles?->first()?->name ?? '-',
            'phone'       => $record->phone ?? '-',
            'is_active'   => $record->is_active ? 'Active' : 'Inactive',
            'completed'   => $record->completed ? 'Completed' : 'Pending',
            'created_at'  => optional($record->created_at)->format('Y-m-d H:i:s') ?? '-',
            'start_date'  => optional($record->start_date)->format('Y-m-d') ?? '-',
            'end_date'    => optional($record->end_date)->format('Y-m-d') ?? '-',
            'deadline'    => optional($record->deadline)->format('Y-m-d') ?? '-',
            default       => (string) ($record->$col ?? '-'),
        };
    }

    /**
     * Convert column index to letter (1=A, 2=B, ...).
     */
    private function columnLetter(int $index): string
    {
        $letter = '';
        while ($index > 0) {
            $index--;
            $letter = chr(65 + ($index % 26)) . $letter;
            $index  = intdiv($index, 26);
        }
        return $letter;
    }
}
