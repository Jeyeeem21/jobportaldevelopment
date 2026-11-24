@props(['application'])
@if($application->interview_at)
    <div class="mt-5 space-y-2 rounded-xl border border-brand-200 bg-brand-50 p-4 text-sm">
        <h3 class="font-bold">Interview Schedule</h3>
        <p>{{ $application->interview_at->format('F d, Y h:i A') }} ({{ config('app.timezone') }})</p>
        <p>{{ $application->interview_mode === 'online' ? 'Online' : 'Face to Face' }}</p>
        @if($application->interview_mode === 'online' && preg_match('~^https?://~i', $application->interview_meeting_link ?? ''))
            <a href="{{ $application->interview_meeting_link }}" target="_blank" rel="noopener noreferrer" class="break-all font-bold text-brand-700 underline">Join interview</a>
        @else
            <p class="whitespace-pre-line">{{ $application->interview_location }}</p>
        @endif
        @if($application->interview_notes)<p class="whitespace-pre-line">{{ $application->interview_notes }}</p>@endif
    </div>
@endif
