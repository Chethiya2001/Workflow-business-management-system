<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct(private DashboardService $dashboard) {}

    public function index(Request $request)
    {
        $companyId = $request->user()->company_id;
        $stats = $this->dashboard->getStats($companyId);
        $recordsByStatus = $this->dashboard->getRecordsByStatus($companyId);
        $monthlyActivity = $this->dashboard->getMonthlyActivity($companyId);
        $recentActivity = $this->dashboard->getRecentActivity($companyId);

        return view('dashboard.index', compact('stats', 'recordsByStatus', 'monthlyActivity', 'recentActivity'));
    }
}
