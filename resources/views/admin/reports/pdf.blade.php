<!doctype html>
<html><head><meta charset="utf-8"><style>
body{font-family:DejaVu Sans,sans-serif;font-size:10px;color:#1e293b} h1{font-size:20px;margin:0 0 5px}.meta{color:#64748b;margin-bottom:18px}
table{width:100%;border-collapse:collapse}th,td{border:1px solid #cbd5e1;padding:7px;text-align:left}th{background:#f1f5f9}
</style></head><body>
<h1>{{ $title }}</h1>
<div class="meta">Reporting Period: {{ $from->format('M d, Y') }} – {{ $to->format('M d, Y') }}<br>Generated: {{ now()->format('M d, Y h:i A') }}</div>
<table><thead><tr>@foreach($headings as $h)<th>{{ $h }}</th>@endforeach</tr></thead>
<tbody>@forelse($rows as $row)<tr>@foreach($row as $cell)<td>{{ $cell }}</td>@endforeach</tr>@empty<tr><td colspan="{{ count($headings) }}">No records found.</td></tr>@endforelse</tbody></table>
</body></html>