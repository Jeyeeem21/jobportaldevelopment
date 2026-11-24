<!DOCTYPE html>
<html lang="en">
<body style="margin:0;background:#f1f5f9;font-family:Arial,sans-serif;color:#0f172a;">
<table width="100%" cellpadding="0" cellspacing="0" style="padding:32px 16px;">
<tr>
<td align="center">
<table width="100%" cellpadding="0" cellspacing="0" style="max-width:640px;background:#ffffff;border-radius:24px;overflow:hidden;">
<tr>
<td style="padding:32px;background:#0A1E4D;color:#ffffff;text-align:center;font-size:24px;font-weight:800;">
    {{ config('app.name', 'JobPortal') }}
</td>
</tr>

<tr>
<td style="padding:36px;">
    <h1 style="margin:0;font-size:28px;">Seminar Registration Confirmed</h1>

    <p style="margin:18px 0 0;line-height:1.7;color:#475569;">
        Hi {{ $registration->applicant?->first_name ?? 'Applicant' }},
        your registration has been received successfully.
    </p>

    <div style="margin:26px 0;padding:22px;border-radius:18px;background:#f8fafc;">
        <p><strong>Registration No.:</strong> {{ $registration->registration_no }}</p>
        <p><strong>Seminar:</strong> {{ $registration->seminar?->title }}</p>
        <p><strong>Speakers:</strong> {{ $registration->seminar?->speaker_names }}</p>
        <p><strong>Date:</strong> {{ $registration->seminar?->seminar_date?->format('M d, Y') }}</p>
        <p><strong>Time:</strong> {{ $registration->seminar?->start_time }} – {{ $registration->seminar?->end_time }}</p>
        <p><strong>Platform:</strong> {{ $registration->seminar?->platform }}</p>
        <p><strong>Status:</strong> {{ ucfirst($registration->status) }}</p>
    </div>

    <p style="line-height:1.7;color:#475569;">
        You can review the seminar details and access the meeting link from your applicant dashboard.
    </p>
    <div style="margin-top:24px;padding:18px;border-radius:16px;background:#fffbeb;border:1px solid #fde68a;">
        <strong style="color:#78350f;">
            When can I join?
        </strong>

        <p style="margin:8px 0 0;line-height:1.7;color:#92400e;">
            The Join Seminar button will become available on

            <strong>
                {{ $registration->seminar?->joinAvailableAt()->format('M d, Y h:i A') }}
            </strong>

            ({{ $registration->seminar?->timezone }}), 15 minutes before the seminar starts.
        </p>
    </div>

    <a
        href="{{ route('applicant.seminars.show', $registration) }}"
        style="display:inline-block;margin-top:18px;padding:14px 22px;background:#7c3aed;color:#ffffff;text-decoration:none;border-radius:12px;font-weight:bold;"
    >
        View Registration
    </a>
</td>
</tr>

<tr>
<td style="padding:20px;background:#f8fafc;text-align:center;color:#94a3b8;font-size:12px;">
    This is an automated notification from {{ config('app.name', 'JobPortal') }}.
</td>
</tr>
</table>
</td>
</tr>
</table>
</body>
</html>
