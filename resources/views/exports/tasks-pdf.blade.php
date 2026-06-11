<!DOCTYPE html>
<html><head><meta charset="utf-8"><title>Tasks Report</title>
<style>body{font-family:DejaVu Sans,sans-serif;font-size:12px}table{width:100%;border-collapse:collapse}th,td{border:1px solid #ddd;padding:8px;text-align:left}th{background:#f4f4f4}h1{font-size:18px}</style>
</head><body>
<h1>Tasks Report</h1>
<p>Generated: {{ now()->format('Y-m-d H:i') }}</p>
<table>
    <thead><tr><th>Title</th><th>Priority</th><th>Status</th><th>Assigned To</th><th>Due Date</th></tr></thead>
    <tbody>
        @foreach($tasks as $t)
        <tr><td>{{ $t->title }}</td><td>{{ $t->priority->label() }}</td><td>{{ $t->status->label() }}</td><td>{{ $t->assignee?->name ?? '-' }}</td><td>{{ $t->due_date?->format('Y-m-d') ?? '-' }}</td></tr>
        @endforeach
    </tbody>
</table>
</body></html>
