@extends('layouts.app')
@section('title', $user->name)
@section('page-title', $user->name)
@section('page-actions')<a href="{{ route('users.edit', $user) }}" class="btn btn-outline-primary btn-sm">Edit</a>@endsection

@section('content')
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card"><div class="card-body text-center">
            <div class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center mb-3" style="width:80px;height:80px;font-size:2rem;">{{ strtoupper(substr($user->name,0,1)) }}</div>
            <h5>{{ $user->name }}</h5>
            <p class="text-muted">{{ $user->email }}</p>
            <span class="badge bg-primary">{{ $user->role?->name }}</span>
            <hr>
            <div class="text-start small">
                <div><strong>Department:</strong> {{ $user->department ?? '-' }}</div>
                <div><strong>Phone:</strong> {{ $user->phone ?? '-' }}</div>
                <div><strong>Company:</strong> {{ $user->company?->name }}</div>
            </div>
        </div></div>
    </div>
    <div class="col-lg-8">
        <div class="card"><div class="card-header bg-white"><h6 class="mb-0">Activity Timeline</h6></div>
            <div class="card-body">
                @forelse($user->activityTimelines as $activity)
                <div class="d-flex mb-3 pb-3 border-bottom">
                    <div class="me-3"><i class="bi bi-circle-fill text-primary" style="font-size:.5rem;"></i></div>
                    <div>
                        <strong>{{ $activity->title }}</strong>
                        <div class="text-muted small">{{ $activity->created_at->format('M d, Y H:i') }}</div>
                        @if($activity->description)<div class="small">{{ $activity->description }}</div>@endif
                    </div>
                </div>
                @empty
                <p class="text-muted mb-0">No activity recorded yet.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
