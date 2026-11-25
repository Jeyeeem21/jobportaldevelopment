<!doctype html>
<html>
<head><meta charset="utf-8"><style>
body{font-family:DejaVu Sans,sans-serif;font-size:10px;color:#1e293b}
h1{font-size:18px;margin:0 0 4px}.meta{margin:0 0 16px;color:#475569;line-height:1.5}
table{width:100%;border-collapse:collapse}th,td{border:1px solid #94a3b8;padding:7px;text-align:left}
th{background:#f1f5f9}.signature{height:24px;width:130px}
</style></head>
<body>
<h1>Seminar Attendance Sheet</h1>
<div class="meta">
<strong>{{ $seminar->title }}</strong><br>
Date: {{ $seminar->seminar_date?->format('M d, Y') }} |
Time: {{ $seminar->start_time }} – {{ $seminar->end_time }}<br>
Speakers: {{ $seminar->speaker_names }} |
Platform/Venue: {{ $seminar->platform }}<br>
Registered Applicants: {{ $registrations->count() }}
</div>
<table>
<thead><tr><th>#</th><th>Applicant</th><th>Email</th><th>Registration No.</th><th>Status</th><th>Signature</th></tr></thead>
<tbody>
@foreach($registrations as $registration)
<tr>
<td>{{ $loop->iteration }}</td>
<td>{{ $registration->applicant?->full_name }}</td>
<td>{{ $registration->applicant?->email }}</td>
<td>{{ $registration->registration_no }}</td>
<td>{{ ucfirst($registration->status) }}</td>
<td class="signature"></td>
</tr>
@endforeach
</tbody>
</table>
</body></html>