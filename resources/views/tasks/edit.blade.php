@extends('layouts.app')
@section('title', 'Edit Task')
@section('page-title', 'Edit Task')

@section('content')
<div class="row justify-content-center"><div class="col-lg-8"><div class="card"><div class="card-body">
    <form method="POST" action="{{ route('tasks.update', $task) }}">
        @csrf @method('PUT')
        <div class="mb-3"><label class="form-label">Title</label><input type="text" name="title" class="form-control" value="{{ $task->title }}" required></div>
        <div class="mb-3"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="3">{{ $task->description }}</textarea></div>
        <div class="row">
            <div class="col-md-6 mb-3"><label class="form-label">Assign To</label>
                <select name="assigned_to" class="form-select"><option value="">Unassigned</option>@foreach($users as $u)<option value="{{ $u->id }}" @selected($task->assigned_to==$u->id)>{{ $u->name }}</option>@endforeach</select>
            </div>
            <div class="col-md-6 mb-3"><label class="form-label">Due Date</label><input type="date" name="due_date" class="form-control" value="{{ $task->due_date?->format('Y-m-d') }}"></div>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3"><label class="form-label">Priority</label>
                <select name="priority" class="form-select">@foreach($priorities as $p)<option value="{{ $p->value }}" @selected($task->priority==$p)>{{ $p->label() }}</option>@endforeach</select>
            </div>
            <div class="col-md-6 mb-3"><label class="form-label">Status</label>
                <select name="status" class="form-select">@foreach($statuses as $s)<option value="{{ $s->value }}" @selected($task->status==$s)>{{ $s->label() }}</option>@endforeach</select>
            </div>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('tasks.show', $task) }}" class="btn btn-outline-secondary">Cancel</a>
    </form>
</div></div></div></div>
@endsection
