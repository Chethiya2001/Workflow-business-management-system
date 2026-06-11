<?php

namespace App\Exports;

use App\Models\BusinessRecord;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class BusinessRecordsExport implements FromCollection, WithHeadings, WithMapping
{
    public function __construct(private int $companyId) {}

    public function collection()
    {
        return BusinessRecord::with('creator')
            ->where('company_id', $this->companyId)
            ->orderByDesc('created_at')
            ->get();
    }

    public function headings(): array
    {
        return ['Reference', 'Title', 'Type', 'Status', 'Created By', 'Created At'];
    }

    public function map($record): array
    {
        return [
            $record->reference_number,
            $record->title,
            $record->type,
            $record->status->label(),
            $record->creator?->name,
            $record->created_at->format('Y-m-d H:i'),
        ];
    }
}
