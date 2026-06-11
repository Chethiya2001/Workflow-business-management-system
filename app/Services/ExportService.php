<?php

namespace App\Services;

use App\Exports\BusinessRecordsExport;
use App\Exports\TasksExport;
use App\Models\BusinessRecord;
use App\Models\Task;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ExportService
{
    public function exportRecordsExcel(int $companyId): BinaryFileResponse
    {
        return Excel::download(
            new BusinessRecordsExport($companyId),
            'business-records-'.now()->format('Y-m-d').'.xlsx'
        );
    }

    public function exportTasksExcel(int $companyId): BinaryFileResponse
    {
        return Excel::download(
            new TasksExport($companyId),
            'tasks-'.now()->format('Y-m-d').'.xlsx'
        );
    }

    public function exportRecordsPdf(int $companyId)
    {
        $records = BusinessRecord::with('creator')
            ->where('company_id', $companyId)
            ->orderByDesc('created_at')
            ->get();

        return Pdf::loadView('exports.records-pdf', compact('records'))
            ->download('business-records-'.now()->format('Y-m-d').'.pdf');
    }

    public function exportTasksPdf(int $companyId)
    {
        $tasks = Task::with(['assignee', 'creator'])
            ->where('company_id', $companyId)
            ->orderByDesc('created_at')
            ->get();

        return Pdf::loadView('exports.tasks-pdf', compact('tasks'))
            ->download('tasks-'.now()->format('Y-m-d').'.pdf');
    }
}
