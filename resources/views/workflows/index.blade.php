@extends('layouts.app')
@section('title', 'Workflows')
@section('page-title', 'Workflow Management')
@section('page-actions')<a href="{{ route('workflows.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i>New Workflow</a>@endsection

@section('content')
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>Name</th><th>Module</th><th>Instances</th><th>Status</th><th>Updated</th><th></th></tr></thead>
            <tbody>
                @forelse($workflows as $wf)
                <tr>
                    <td><strong>{{ $wf->name }}</strong><br><small class="text-muted">{{ $wf->description }}</small></td>
                    <td><span class="badge bg-secondary">{{ $wf->module }}</span></td>
                    <td>{{ $wf->instances_count }}</td>
                    <td><span class="badge {{ $wf->is_active ? 'bg-success' : 'bg-secondary' }}">{{ $wf->is_active ? 'Active' : 'Inactive' }}</span></td>
                    <td class="text-muted">{{ $wf->updated_at->diffForHumans() }}</td>
                    <td>
                        <a href="{{ route('workflows.builder', $wf) }}" class="btn btn-sm btn-primary">Builder</a>
                        <a href="{{ route('workflows.show', $wf) }}" class="btn btn-sm btn-outline-secondary">View</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">No workflows configured</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($workflows->hasPages())<div class="card-footer">{{ $workflows->links() }}</div>@endif
</div>
@endsection
