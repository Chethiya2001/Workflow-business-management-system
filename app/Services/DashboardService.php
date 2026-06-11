<?php

namespace App\Services;

use App\Enums\RecordStatus;
use App\Models\AuditLog;
use App\Models\BusinessRecord;
use App\Models\Task;
use App\Models\User;
use App\Models\WorkflowInstance;
use Illuminate\Support\Carbon;

class DashboardService
{
    public function getStats(int $companyId): array
    {
        return [
            'users' => User::where('company_id', $companyId)->where('is_active', true)->count(),
            'records' => BusinessRecord::where('company_id', $companyId)->count(),
            'tasks' => Task::where('company_id', $companyId)->count(),
            'pending_tasks' => Task::where('company_id', $companyId)->where('status', RecordStatus::Pending)->count(),
            'active_workflows' => WorkflowInstance::where('company_id', $companyId)->whereNull('completed_at')->count(),
            'pending_records' => BusinessRecord::where('company_id', $companyId)->where('status', RecordStatus::Pending)->count(),
            'in_review' => BusinessRecord::where('company_id', $companyId)->where('status', RecordStatus::InReview)->count(),
            'approved' => BusinessRecord::where('company_id', $companyId)->where('status', RecordStatus::Approved)->count(),
        ];
    }

    public function getRecordsByStatus(int $companyId): array
    {
        $statuses = RecordStatus::cases();
        $data = [];

        foreach ($statuses as $status) {
            $data[] = [
                'label' => $status->label(),
                'value' => BusinessRecord::where('company_id', $companyId)->where('status', $status)->count(),
            ];
        }

        return $data;
    }

    public function getMonthlyActivity(int $companyId, int $months = 6): array
    {
        $labels = [];
        $records = [];
        $tasks = [];

        for ($i = $months - 1; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $labels[] = $date->format('M Y');

            $records[] = BusinessRecord::where('company_id', $companyId)
                ->whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->count();

            $tasks[] = Task::where('company_id', $companyId)
                ->whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->count();
        }

        return compact('labels', 'records', 'tasks');
    }

    public function getRecentActivity(int $companyId, int $limit = 10)
    {
        return AuditLog::with('user')
            ->where('company_id', $companyId)
            ->orderByDesc('created_at')
            ->limit($limit)
            ->get();
    }
}
