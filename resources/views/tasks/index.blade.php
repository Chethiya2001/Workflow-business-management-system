@extends('layouts.app')
@section('title', 'Tasks')
@section('page-title', 'Tasks')
@section('page-actions')
    <div class="btn-group">
        <a href="{{ route('tasks.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i>New Task</a>
        <a href="{{ route('export.tasks.excel') }}" class="btn btn-outline-secondary btn-sm">Excel</a>
        <a href="{{ route('export.tasks.pdf') }}" class="btn btn-outline-secondary btn-sm">PDF</a>
    </div>
@endsection

@section('content')
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>Title</th><th>Priority</th><th>Status</th><th>Assigned To</th><th>Due Date</th><th></th></tr></thead>
            <tbody>
                @forelse($tasks as $task)
                <tr>
                    <td>{{ $task->title }}</td>
                    <td><span class="badge {{ $task->priority->badgeClass() }}">{{ $task->priority->label() }}</span></td>
                    <td><span class="badge badge-status {{ $task->status->badgeClass() }}">{{ $task->status->label() }}</span></td>
                    <td>{{ $task->assignee?->name ?? 'Unassigned' }}</td>
                    <td class="text-muted">{{ $task->due_date?->format('M d, Y') ?? '-' }}</td>
                    <td><a href="{{ route('tasks.show', $task) }}" class="btn btn-sm btn-outline-primary">View</a></td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">No tasks found</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($tasks->hasPages())<div class="card-footer">{{ $tasks->links() }}</div>@endif
</div>
@endsection
