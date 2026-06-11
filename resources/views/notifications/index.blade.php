@extends('layouts.app')
@section('title', 'Notifications')
@section('page-title', 'Notifications')
@section('page-actions')
    <form method="POST" action="{{ route('notifications.read-all') }}" class="d-inline">@csrf<button class="btn btn-outline-primary btn-sm">Mark All Read</button></form>
@endsection

@section('content')
<div class="card">
    <div class="list-group list-group-flush">
        @forelse($notifications as $notification)
        <div class="list-group-item {{ $notification->read_at ? '' : 'bg-light' }}">
            <div class="d-flex justify-content-between">
                <div>
                    <strong>{{ $notification->data['title'] ?? 'Notification' }}</strong>
                    <p class="mb-0 small">{{ $notification->data['message'] ?? '' }}</p>
                    <small class="text-muted">{{ $notification->created_at->diffForHumans() }}</small>
                </div>
                @if(!$notification->read_at)
                <form method="POST" action="{{ route('notifications.read', $notification->id) }}">@csrf<button class="btn btn-sm btn-outline-secondary">Mark Read</button></form>
                @endif
            </div>
        </div>
        @empty
        <div class="list-group-item text-center text-muted py-4">No notifications</div>
        @endforelse
    </div>
    @if($notifications->hasPages())<div class="card-footer">{{ $notifications->links() }}</div>@endif
</div>
@endsection
