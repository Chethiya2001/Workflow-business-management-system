@extends('layouts.app')
@section('title', 'Edit User')
@section('page-title', 'Edit User')

@section('content')
<div class="row justify-content-center"><div class="col-lg-8"><div class="card"><div class="card-body">
    <form method="POST" action="{{ route('users.update', $user) }}">
        @csrf @method('PUT')
        <div class="row">
            <div class="col-md-6 mb-3"><label class="form-label">Name</label><input type="text" name="name" class="form-control" value="{{ $user->name }}" required></div>
            <div class="col-md-6 mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="{{ $user->email }}" required></div>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3"><label class="form-label">Password <small class="text-muted">(leave blank to keep)</small></label><input type="password" name="password" class="form-control"></div>
            <div class="col-md-6 mb-3"><label class="form-label">Role</label>
                <select name="role_id" class="form-select" required>@foreach($roles as $r)<option value="{{ $r->id }}" @selected($user->role_id==$r->id)>{{ $r->name }}</option>@endforeach</select>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3"><label class="form-label">Phone</label><input type="text" name="phone" class="form-control" value="{{ $user->phone }}"></div>
            <div class="col-md-6 mb-3"><label class="form-label">Department</label><input type="text" name="department" class="form-control" value="{{ $user->department }}"></div>
        </div>
        <div class="mb-3 form-check"><input type="checkbox" name="is_active" class="form-check-input" id="active" @checked($user->is_active)><label class="form-check-label" for="active">Active</label></div>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('users.show', $user) }}" class="btn btn-outline-secondary">Cancel</a>
    </form>
</div></div></div></div>
@endsection
