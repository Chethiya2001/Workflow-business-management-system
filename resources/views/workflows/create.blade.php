@extends('layouts.app')
@section('title', 'New Workflow')
@section('page-title', 'Create Workflow')

@section('content')
<div class="row justify-content-center"><div class="col-lg-8"><div class="card"><div class="card-body">
    <form method="POST" action="{{ route('workflows.store') }}">
        @csrf
        <div class="mb-3"><label class="form-label">Name</label><input type="text" name="name" class="form-control" required></div>
        <div class="mb-3"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="3"></textarea></div>
        <div class="mb-3"><label class="form-label">Module</label>
            <select name="module" class="form-select" required>
                <option value="records">Business Records</option>
                <option value="tasks">Tasks</option>
                <option value="orders">Orders</option>
                <option value="general">General</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Create & Configure Steps</button>
    </form>
</div></div></div></div>
@endsection
