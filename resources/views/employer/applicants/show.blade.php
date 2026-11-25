@extends('layouts.employer')

@section('title', 'Applicant Details')
@section('page_title', 'Applicant Details')

@section('content')
<x-application-conversation-link :application="$application" />
<a href="{{ route('employer.applicants.index') }}" class="mb-6 inline-flex items-center gap-2 text-sm font-bold text-slate-500 hover:text-brand-600">
    <i data-lucide="arrow-left" class="size-4"></i> Back to applicants
</a>

<div class="grid gap-7 xl:grid-cols-[minmax(0,1fr)_360px]">
    <div class="space-y-7">
        <section class="rounded-3xl border border-slate-200 bg-white p-7 shadow-sm">
            <div class="flex flex-col gap-5 sm:flex-row sm:items-center">
                <span class="grid size-24 shrink-0 place-items-center overflow-hidden rounded-[2rem] bg-brand-50 font-display text-3xl font-extrabold text-brand-700">
                    @if ($application->applicant?->avatar)
                        <img src="{{ asset('storage/'.$application->applicant->avatar) }}" class="h-full w-full object-cover">
                    @else
                        {{ strtoupper(substr($application->applicant?->first_name ?? 'A', 0, 1).substr($application->applicant?->last_name ?? '', 0, 1)) }}
                    @endif
                </span>

                <div class="flex-1">
                    <h2 class="font-display text-3xl font-extrabold">{{ $application->applicant?->full_name }}</h2>
                    <p class="mt-2 text-sm font-semibold text-brand-600">{{ $application->applicant?->applicantProfile?->headline }}</p>
                    <div class="mt-4 flex flex-wrap gap-4 text-sm text-slate-500">
                        <span class="flex items-center gap-2"><i data-lucide="mail" class="size-4"></i>{{ $application->applicant?->email }}</span>
                        <span class="flex items-center gap-2"><i data-lucide="phone" class="size-4"></i>{{ $application->applicant?->phone ?: 'Not provided' }}</span>
                        <span class="flex items-center gap-2"><i data-lucide="map-pin" class="size-4"></i>{{ $application->applicant?->applicantProfile?->address ?: ($application->applicant?->applicantProfile?->city?->name ?? 'Not specified') }}</span>
                    </div>
                </div>
            </div>
        </section>

        <section class="rounded-3xl border border-slate-200 bg-white p-7 shadow-sm">
            <h2 class="font-display text-2xl font-extrabold">Professional Summary</h2>
            <p class="mt-4 whitespace-pre-line text-sm leading-8 text-slate-600">{{ $application->applicant?->applicantProfile?->professional_summary ?: 'No professional summary provided.' }}</p>
        </section>

        @if ($application->applicant?->experiences->isNotEmpty())
            <section class="rounded-3xl border border-slate-200 bg-white p-7 shadow-sm">
                <h2 class="font-display text-2xl font-extrabold">Work Experience</h2>
                <div class="mt-6 grid gap-6">
                    @foreach ($application->applicant->experiences as $experience)
                        <div class="border-l-2 border-brand-200 pl-5">
                            <h3 class="font-extrabold">{{ $experience->job_title }}</h3>
                            <p class="mt-1 text-sm text-brand-600">{{ $experience->company_name }}</p>
                            <small class="mt-2 block text-xs text-slate-400">
                                {{ $experience->started_at?->format('M Y') }} —
                                {{ $experience->is_current ? 'Present' : $experience->ended_at?->format('M Y') }}
                            </small>
                            @if ($experience->description)<p class="mt-3 text-sm leading-7 text-slate-600">{{ $experience->description }}</p>@endif
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        @if ($application->applicant?->applicantSkills->isNotEmpty())
            <section class="rounded-3xl border border-slate-200 bg-white p-7 shadow-sm">
                <h2 class="font-display text-2xl font-extrabold">Skills</h2>
                <div class="mt-5 flex flex-wrap gap-2">
                    @foreach ($application->applicant->applicantSkills as $applicantSkill)
                        <span class="rounded-full bg-brand-50 px-4 py-2 text-sm font-bold text-brand-700">{{ $applicantSkill->skill?->name }}</span>
                    @endforeach
                </div>
            </section>
        @endif
    </div>

    <aside class="space-y-5">
        <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="font-display text-xl font-extrabold">Application</h2>
            <x-interview-details :application="$application" />
            <div class="mt-5 grid gap-4 text-sm">
                <div><small class="text-slate-400">Applied For</small><p class="mt-1 font-bold">{{ $application->job?->title }}</p></div>
                <div><small class="text-slate-400">Application No.</small><p class="mt-1 font-bold">{{ $application->application_no }}</p></div>
                <div><small class="text-slate-400">Applied Date</small><p class="mt-1 font-bold">{{ $application->applied_at?->format('M d, Y') }}</p></div>
                <div><small class="text-slate-400">Expected Salary</small><p class="mt-1 font-bold">{{ $application->expected_salary ? ($siteSettings['currency'] ?? 'PHP').' '.number_format($application->expected_salary, 2) : 'Not specified' }}</p></div>
            </div>

            @if ($application->resume)
                <a href="{{ route('applications.resumes.download', $application) }}" target="_blank" class="mt-6 flex min-h-12 items-center justify-center gap-2 rounded-xl border border-brand-200 bg-brand-50 text-sm font-bold text-brand-700">
                    <i data-lucide="file-text" class="size-4"></i> View Resume
                </a>
            @endif
        </section>

        <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="font-display text-xl font-extrabold">Update Status</h2>

            <form action="{{ route('employer.applicants.status', $application) }}" method="POST" class="mt-5 space-y-4" x-data="{ status: @js(old('status', $application->status)), mode: @js(old('interview_mode', $application->interview_mode ?? 'online')) }">
                @csrf
                @method('PATCH')

                <select name="status" x-model="status" required class="min-h-12 w-full rounded-xl border border-slate-200 bg-slate-50 px-3 text-sm">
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
    </aside>
</div>
@endsection
