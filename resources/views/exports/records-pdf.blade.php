<!DOCTYPE html>
<html><head><meta charset="utf-8"><title>Business Records Report</title>
<style>body{font-family:DejaVu Sans,sans-serif;font-size:12px}table{width:100%;border-collapse:collapse}th,td{border:1px solid #ddd;padding:8px;text-align:left}th{background:#f4f4f4}h1{font-size:18px}</style>
</head><body>
<h1>Business Records Report</h1>
<p>Generated: {{ now()->format('Y-m-d H:i') }}</p>
<table>
    <thead><tr><th>Reference</th><th>Title</th><th>Type</th><th>Status</th><th>Created By</th><th>Date</th></tr></thead>
    <tbody>
        @foreach($records as $r)
        <tr><td>{{ $r->reference_number }}</td><td>{{ $r->title }}</td><td>{{ $r->type }}</td><td>{{ $r->status->label() }}</td><td>{{ $r->creator?->name }}</td><td>{{ $r->created_at->format('Y-m-d') }}</td></tr>
        @endforeach
    </tbody>
</table>
</body></html>
