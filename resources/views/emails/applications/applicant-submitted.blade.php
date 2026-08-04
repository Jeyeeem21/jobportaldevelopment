<!DOCTYPE html>
<html lang="en">
<body style="margin:0;background:#f1f5f9;font-family:Arial,sans-serif;color:#0f172a;">
<table width="100%" cellpadding="0" cellspacing="0" style="padding:32px 16px;">
<tr><td align="center">
<table width="100%" cellpadding="0" cellspacing="0" style="max-width:640px;background:#fff;border-radius:24px;overflow:hidden;">
<tr><td style="padding:30px;background:#0A1E4D;color:white;text-align:center;font-size:24px;font-weight:800;">{{ config('app.name','JobPortal') }}</td></tr>
<tr><td style="padding:36px;">

<h1 style="margin:0;font-size:28px;">Application Submitted Successfully</h1>
<p style="margin:18px 0 0;line-height:1.7;color:#475569;">Hi {{ $application->applicant?->first_name ?? 'Applicant' }}, your application has been sent successfully.</p>
<div style="margin:26px 0;padding:22px;border-radius:18px;background:#f8fafc;">
<p><strong>Application No.:</strong> {{ $application->application_no }}</p>
<p><strong>Job:</strong> {{ $application->job?->title }}</p>
<p><strong>Company:</strong> {{ $application->job?->company?->name }}</p>
<p><strong>Status:</strong> {{ ucwords(str_replace('_',' ',$application->status)) }}</p>
<p><strong>Applied On:</strong> {{ $application->applied_at?->format('M d, Y h:i A') }}</p>
</div>
<a href="{{ route('applicant.applications.show',$application) }}" style="display:inline-block;padding:14px 22px;background:#7c3aed;color:white;text-decoration:none;border-radius:12px;font-weight:bold;">View Application</a>

</td></tr>
<tr><td style="padding:20px;background:#f8fafc;text-align:center;color:#94a3b8;font-size:12px;">This is an automated notification from {{ config('app.name','JobPortal') }}.</td></tr>
</table>
</td></tr>
</table>
</body>
</html>
