@extends('layouts.app')
@section('title', $record->title)
@section('page-title', $record->title)
@section('page-actions')
    <a href="{{ route('records.edit', $record) }}" class="btn btn-outline-primary btn-sm">Edit</a>
@endsection

@section('content')
<div class="row g-4">
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between mb-3">
                    <code>{{ $record->reference_number }}</code>
                    <span class="badge badge-status {{ $record->status->badgeClass() }}">{{ $record->status->label() }}</span>
                </div>
                <p class="text-muted">{{ $record->description }}</p>
                <div class="row text-muted small">
                    <div class="col-md-4"><strong>Type:</strong> {{ $record->type }}</div>
                    <div class="col-md-4"><strong>Created by:</strong> {{ $record->creator?->name }}</div>
                    <div class="col-md-4"><strong>Date:</strong> {{ $record->created_at->format('M d, Y H:i') }}</div>
                </div>
            </div>
        </div>

        @if($instance)
        <div class="card mb-4">
            <div class="card-header bg-white"><h6 class="mb-0">Workflow Actions</h6></div>
            <div class="card-body">
                <p>Current step: <strong>{{ $instance->currentStep?->name ?? 'N/A' }}</strong></p>
                @if(count($transitions))
                <form method="POST" action="{{ route('records.transition', $record) }}" class="d-flex flex-wrap gap-2 align-items-end">
                    @csrf
                    @foreach($transitions as $t)
                    <button type="submit" name="action" value="{{ $t->action }}" class="btn btn-{{ $t->action === 'reject' ? 'danger' : ($t->action === 'approve' ? 'success' : 'primary') }}">
                        {{ $t->label }}
                    </button>
                    @endforeach
                    <div class="w-100 mt-2">
                        <input type="text" name="notes" class="form-control" placeholder="Optional notes...">
                    </div>
                </form>
                @else
                <p class="text-muted mb-0">No actions available for your role at this step.</p>
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-header bg-white"><h6 class="mb-0">Workflow Timeline</h6></div>
            <div class="card-body">
                <div class="timeline">
                    @foreach($record->workflowInstances->first()?->logs ?? [] as $log)
                    <div class="d-flex mb-3">
                        <div class="me-3"><span class="badge bg-primary rounded-pill">&nbsp;</span></div>
                        <div>
                            <strong>{{ $log->action }}</strong> by {{ $log->performer?->name }}
                            <div class="text-muted small">{{ $log->created_at->format('M d, Y H:i') }}</div>
                            @if($log->notes)<div class="small">{{ $log->notes }}</div>@endif
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
