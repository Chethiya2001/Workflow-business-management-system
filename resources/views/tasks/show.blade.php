@extends('layouts.app')
@section('title', $task->title)
@section('page-title', $task->title)
@section('page-actions')<a href="{{ route('tasks.edit', $task) }}" class="btn btn-outline-primary btn-sm">Edit</a>@endsection

@section('content')
<div class="card"><div class="card-body">
    <div class="d-flex justify-content-between mb-3">
        <span class="badge {{ $task->priority->badgeClass() }}">{{ $task->priority->label() }}</span>
        <span class="badge badge-status {{ $task->status->badgeClass() }}">{{ $task->status->label() }}</span>
    </div>
    <p>{{ $task->description }}</p>
    <div class="row text-muted small">
        <div class="col-md-3"><strong>Assigned:</strong> {{ $task->assignee?->name ?? 'Unassigned' }}</div>
        <div class="col-md-3"><strong>Created by:</strong> {{ $task->creator?->name }}</div>
        <div class="col-md-3"><strong>Due:</strong> {{ $task->due_date?->format('M d, Y') ?? '-' }}</div>
        <div class="col-md-3"><strong>Record:</strong> {{ $task->businessRecord?->title ?? '-' }}</div>
    </div>
</div></div>
@endsection
