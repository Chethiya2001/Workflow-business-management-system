@extends('layouts.app')
@section('title', 'Edit Workflow')
@section('page-title', 'Edit Workflow')

@section('content')
<div class="row justify-content-center"><div class="col-lg-8"><div class="card"><div class="card-body">
    <form method="POST" action="{{ route('workflows.update', $workflow) }}">
        @csrf @method('PUT')
        <div class="mb-3"><label class="form-label">Name</label><input type="text" name="name" class="form-control" value="{{ $workflow->name }}" required></div>
        <div class="mb-3"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="3">{{ $workflow->description }}</textarea></div>
        <div class="mb-3"><label class="form-label">Module</label><input type="text" name="module" class="form-control" value="{{ $workflow->module }}" required></div>
        <div class="mb-3 form-check"><input type="checkbox" name="is_active" class="form-check-input" id="active" @checked($workflow->is_active)><label class="form-check-label" for="active">Active</label></div>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('workflows.index') }}" class="btn btn-outline-secondary">Cancel</a>
    </form>
</div></div></div></div>
@endsection
