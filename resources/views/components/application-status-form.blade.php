@props(['application', 'action'])

<section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
    <h2 class="font-display text-xl font-extrabold">Update Status</h2>

    <form action="{{ $action }}" method="POST" class="mt-5 space-y-4" x-data="{ status: @js(old('status', $application->status)), mode: @js(old('interview_mode', $application->interview_mode ?? 'online')) }">
        @csrf
        @method('PATCH')

        <select aria-label="Application status" name="status" x-model="status" required class="min-h-12 w-full rounded-xl border border-slate-200 bg-slate-50 px-3 text-sm">
            @foreach (['submitted', 'under_review', 'shortlisted', 'interview', 'offered', 'hired', 'rejected'] as $status)
                <option value="{{ $status }}" @selected(old('status', $application->status) === $status)>{{ ucwords(str_replace('_', ' ', $status)) }}</option>
            @endforeach
        </select>

        <fieldset x-show="status === 'interview'" :disabled="status !== 'interview'" class="space-y-4 rounded-xl border border-brand-200 p-4">
            <legend class="px-1 text-sm font-bold">Interview Schedule</legend>
            <label class="block text-sm font-bold">Date and Time ({{ config('app.timezone') }})
                <input type="datetime-local" name="interview_at" value="{{ old('interview_at', $application->interview_at?->format('Y-m-d\TH:i')) }}" :required="status === 'interview'" class="mt-2 min-h-12 w-full min-w-0 rounded-xl border border-slate-200 px-3">
            </label>
            <label class="block text-sm font-bold">Interview Mode
                <select name="interview_mode" x-model="mode" class="mt-2 min-h-12 w-full rounded-xl border border-slate-200 px-3">
                    <option value="online">Online</option>
                    <option value="face_to_face">Face to Face</option>
                </select>
            </label>
            <label x-show="mode === 'online'" class="block text-sm font-bold">Meeting Link
                <input type="url" name="interview_meeting_link" :disabled="mode !== 'online'" :required="status === 'interview' && mode === 'online'" value="{{ old('interview_meeting_link', $application->interview_meeting_link) }}" class="mt-2 min-h-12 w-full rounded-xl border border-slate-200 px-3">
            </label>
            <label x-show="mode === 'face_to_face'" class="block text-sm font-bold">Interview Address
                <textarea name="interview_location" :disabled="mode !== 'face_to_face'" :required="status === 'interview' && mode === 'face_to_face'" class="mt-2 w-full rounded-xl border border-slate-200 p-3">{{ old('interview_location', $application->interview_location) }}</textarea>
            </label>
        </fieldset>
        <label x-show="status === 'interview'" class="block text-sm font-bold">Interview Details for Applicant
            <textarea name="interview_notes" :disabled="status !== 'interview'" rows="3" maxlength="5000" placeholder="What to prepare, who to meet, and other instructions" class="mt-2 w-full rounded-xl border border-slate-200 p-3">{{ old('interview_notes', $application->interview_notes) }}</textarea>
        </label>
        <textarea name="remarks" rows="3" placeholder="Status remarks..." class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-3 text-sm">{{ old('remarks') }}</textarea>
        <textarea name="employer_notes" rows="4" placeholder="Private employer notes..." class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-3 text-sm">{{ old('employer_notes', $application->employer_notes) }}</textarea>
        <textarea name="rejection_reason" rows="3" placeholder="Required when rejected" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-3 text-sm">{{ old('rejection_reason', $application->rejection_reason) }}</textarea>

        <button class="flex min-h-12 w-full items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-brand-600 to-fuchsia-600 px-5 text-sm font-extrabold text-white">
            <i data-lucide="save" class="size-4"></i> Update Application
        </button>
    </form>
</section>
