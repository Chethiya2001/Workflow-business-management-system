@extends('layouts.app')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-3"><div class="card stat-card"><div class="card-body d-flex align-items-center"><div class="stat-icon bg-primary bg-opacity-10 text-primary me-3"><i class="bi bi-people"></i></div><div><div class="text-muted small">Users</div><h4 class="mb-0">{{ $stats['users'] }}</h4></div></div></div></div>
    <div class="col-md-3"><div class="card stat-card"><div class="card-body d-flex align-items-center"><div class="stat-icon bg-success bg-opacity-10 text-success me-3"><i class="bi bi-folder2"></i></div><div><div class="text-muted small">Records</div><h4 class="mb-0">{{ $stats['records'] }}</h4></div></div></div></div>
    <div class="col-md-3"><div class="card stat-card"><div class="card-body d-flex align-items-center"><div class="stat-icon bg-warning bg-opacity-10 text-warning me-3"><i class="bi bi-check2-square"></i></div><div><div class="text-muted small">Pending Tasks</div><h4 class="mb-0">{{ $stats['pending_tasks'] }}</h4></div></div></div></div>
    <div class="col-md-3"><div class="card stat-card"><div class="card-body d-flex align-items-center"><div class="stat-icon bg-info bg-opacity-10 text-info me-3"><i class="bi bi-bezier2"></i></div><div><div class="text-muted small">Active Workflows</div><h4 class="mb-0">{{ $stats['active_workflows'] }}</h4></div></div></div></div>
</div>

<div class="row g-4">
    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header bg-white"><h6 class="mb-0">Records by Status</h6></div>
            <div class="card-body"><canvas id="statusChart" height="250"></canvas></div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header bg-white"><h6 class="mb-0">Monthly Activity</h6></div>
            <div class="card-body"><canvas id="activityChart" height="250"></canvas></div>
        </div>
    </div>
</div>

<div class="card mt-4">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h6 class="mb-0">Recent Activity</h6>
        <a href="{{ route('audit-logs.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>User</th><th>Action</th><th>Module</th><th>Time</th></tr></thead>
            <tbody>
                @forelse($recentActivity as $log)
                <tr>
                    <td>{{ $log->user?->name ?? 'System' }}</td>
                    <td><span class="badge bg-secondary">{{ $log->action }}</span></td>
                    <td>{{ $log->module }}</td>
                    <td class="text-muted">{{ $log->created_at->diffForHumans() }}</td>
                </tr>
                @empty
                <tr><td colspan="4" class="text-center text-muted py-4">No activity yet</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
new Chart(document.getElementById('statusChart'), {
    type: 'doughnut',
    data: {
        labels: @json(collect($recordsByStatus)->pluck('label')),
        datasets: [{ data: @json(collect($recordsByStatus)->pluck('value')), backgroundColor: ['#6c757d','#0dcaf0','#198754','#dc3545','#0d6efd'] }]
    },
    options: { plugins: { legend: { position: 'bottom' } } }
});
new Chart(document.getElementById('activityChart'), {
    type: 'bar',
    data: {
        labels: @json($monthlyActivity['labels']),
        datasets: [
            { label: 'Records', data: @json($monthlyActivity['records']), backgroundColor: '#3b82f6' },
            { label: 'Tasks', data: @json($monthlyActivity['tasks']), backgroundColor: '#10b981' }
        ]
    },
    options: { scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } } }
});
</script>
@endpush
