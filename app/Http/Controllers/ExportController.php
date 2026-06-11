<?php

namespace App\Http\Controllers;

use App\Services\ExportService;
use Illuminate\Http\Request;

class ExportController extends Controller
{
    public function __construct(private ExportService $export) {}

    public function recordsExcel(Request $request)
    {
        return $this->export->exportRecordsExcel($request->user()->company_id);
    }

    public function recordsPdf(Request $request)
    {
        return $this->export->exportRecordsPdf($request->user()->company_id);
    }

    public function tasksExcel(Request $request)
    {
        return $this->export->exportTasksExcel($request->user()->company_id);
    }

    public function tasksPdf(Request $request)
    {
        return $this->export->exportTasksPdf($request->user()->company_id);
    }
}
