@extends('layouts.app')
@section('title', 'New Task')
@section('page-title', 'Create Task')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card"><div class="card-body">
            <form method="POST" action="{{ route('tasks.store') }}">
                @csrf
                <div class="mb-3"><label class="form-label">Title</label><input type="text" name="title" class="form-control" required></div>
                <div class="mb-3"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="3"></textarea></div>
                <div class="row">
                    <div class="col-md-6 mb-3"><label class="form-label">Assign To</label>
                        <select name="assigned_to" class="form-select"><option value="">Unassigned</option>@foreach($users as $u)<option value="{{ $u->id }}">{{ $u->name }}</option>@endforeach</select>
                    </div>
                    <div class="col-md-6 mb-3"><label class="form-label">Due Date</label><input type="date" name="due_date" class="form-control"></div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3"><label class="form-label">Priority</label>
                        <select name="priority" class="form-select">@foreach($priorities as $p)<option value="{{ $p->value }}">{{ $p->label() }}</option>@endforeach</select>
                    </div>
                    <div class="col-md-6 mb-3"><label class="form-label">Status</label>
                        <select name="status" class="form-select">@foreach($statuses as $s)<option value="{{ $s->value }}">{{ $s->label() }}</option>@endforeach</select>
                    </div>
                </div>
                <div class="mb-3"><label class="form-label">Related Record</label>
                    <select name="business_record_id" class="form-select"><option value="">None</option>@foreach($records as $r)<option value="{{ $r->id }}">{{ $r->title }}</option>@endforeach</select>
                </div>
                <button type="submit" class="btn btn-primary">Create Task</button>
                <a href="{{ route('tasks.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </form>
        </div></div>
    </div>
</div>
@endsection
