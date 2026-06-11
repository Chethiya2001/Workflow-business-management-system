<?php

namespace App\Exports;

use App\Models\Task;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class TasksExport implements FromCollection, WithHeadings, WithMapping
{
    public function __construct(private int $companyId) {}

    public function collection()
    {
        return Task::with(['assignee', 'creator'])
            ->where('company_id', $this->companyId)
            ->orderByDesc('created_at')
            ->get();
    }

    public function headings(): array
    {
        return ['Title', 'Priority', 'Status', 'Assigned To', 'Due Date', 'Created By', 'Created At'];
    }

    public function map($task): array
    {
        return [
            $task->title,
            $task->priority->label(),
            $task->status->label(),
            $task->assignee?->name ?? 'Unassigned',
            $task->due_date?->format('Y-m-d') ?? '-',
            $task->creator?->name,
            $task->created_at->format('Y-m-d H:i'),
        ];
    }
}
