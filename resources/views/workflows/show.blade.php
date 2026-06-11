@extends('layouts.app')
@section('title', $workflow->name)
@section('page-title', $workflow->name)
@section('page-actions')
    <a href="{{ route('workflows.builder', $workflow) }}" class="btn btn-primary btn-sm">Open Builder</a>
    <a href="{{ route('workflows.edit', $workflow) }}" class="btn btn-outline-secondary btn-sm">Edit</a>
@endsection

@section('content')
<div class="row g-4">
    <div class="col-lg-8">
        <div class="card mb-4"><div class="card-body">
            <p>{{ $workflow->description }}</p>
            <span class="badge bg-secondary me-2">{{ $workflow->module }}</span>
            <span class="badge {{ $workflow->is_active ? 'bg-success' : 'bg-secondary' }}">{{ $workflow->is_active ? 'Active' : 'Inactive' }}</span>
        </div></div>
        <div class="card"><div class="card-header bg-white"><h6 class="mb-0">Steps ({{ $workflow->steps->count() }})</h6></div>
            <div class="card-body">
                @foreach($workflow->steps as $step)
                <div class="d-flex align-items-center mb-2 p-2 border rounded">
                    <span class="badge bg-primary me-2">{{ $step->step_order + 1 }}</span>
                    <div class="flex-grow-1"><strong>{{ $step->name }}</strong> <span class="text-muted">({{ $step->status_key }})</span></div>
                    @if($step->requiredRole)<span class="badge bg-info">{{ $step->requiredRole->name }}</span>@endif
                </div>
                @endforeach
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card"><div class="card-header bg-white"><h6 class="mb-0">Transitions</h6></div>
            <ul class="list-group list-group-flush">
                @foreach($workflow->transitions as $t)
                <li class="list-group-item small">{{ $t->fromStep?->name }} → {{ $t->toStep?->name }} <span class="badge bg-secondary">{{ $t->label }}</span></li>
                @endforeach
            </ul>
        </div>
    </div>
</div>
@endsection
