@extends('layouts.app')
@section('title', 'Business Records')
@section('page-title', 'Business Records')
@section('page-actions')
    <div class="btn-group">
        <a href="{{ route('records.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i>New Record</a>
        <a href="{{ route('export.records.excel') }}" class="btn btn-outline-secondary btn-sm">Excel</a>
        <a href="{{ route('export.records.pdf') }}" class="btn btn-outline-secondary btn-sm">PDF</a>
    </div>
@endsection

@section('content')
<div class="card mb-3">
    <div class="card-body">
        <form class="row g-2" method="GET">
            <div class="col-md-4"><input type="text" name="search" class="form-control" placeholder="Search..." value="{{ request('search') }}"></div>
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">All Statuses</option>
                    @foreach(\App\Enums\RecordStatus::cases() as $s)
                    <option value="{{ $s->value }}" @selected(request('status')==$s->value)>{{ $s->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2"><button class="btn btn-outline-primary w-100">Filter</button></div>
        </form>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>Reference</th><th>Title</th><th>Type</th><th>Status</th><th>Created By</th><th>Date</th><th></th></tr></thead>
            <tbody>
                @forelse($records as $record)
                <tr>
                    <td><code>{{ $record->reference_number }}</code></td>
                    <td>{{ $record->title }}</td>
                    <td>{{ $record->type }}</td>
                    <td><span class="badge badge-status {{ $record->status->badgeClass() }}">{{ $record->status->label() }}</span></td>
                    <td>{{ $record->creator?->name }}</td>
                    <td class="text-muted">{{ $record->created_at->format('M d, Y') }}</td>
                    <td><a href="{{ route('records.show', $record) }}" class="btn btn-sm btn-outline-primary">View</a></td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">No records found</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($records->hasPages())<div class="card-footer">{{ $records->links() }}</div>@endif
</div>
@endsection
