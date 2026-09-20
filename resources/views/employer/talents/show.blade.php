@extends('layouts.employer')

@section('title', 'Talent Profile')
@section('page_title', 'Talent Profile')

@section('content')
@php($profile = $applicant->applicantProfile)
<div class="space-y-6">
    <a href="{{ route('employer.talents.index') }}" class="inline-flex items-center gap-2 text-sm font-bold text-brand-700">← Back to Talent Search</a>

    <section class="rounded-3xl border border-slate-200 bg-white p-7 shadow-sm">
        <h1 class="font-display text-3xl font-extrabold">{{ $applicant->full_name }}</h1>
        <p class="mt-2 text-lg font-bold text-brand-700">{{ $profile?->headline ?: 'Applicant' }}</p>
        @if($profile?->professional_summary)
            <p class="mt-5 max-w-4xl whitespace-pre-line text-sm leading-7 text-slate-600">{{ $profile->professional_summary }}</p>
        @endif
    </section>

    <div class="grid gap-6 xl:grid-cols-2">
        <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="font-display text-xl font-extrabold">Skills</h2>
            @if($profile?->skills_public)
                <div class="mt-4 flex flex-wrap gap-2">
                    @forelse($applicant->applicantSkills as $item)
                        <span class="rounded-full bg-cyan-50 px-3 py-2 text-xs font-bold text-cyan-700">
                            {{ $item->skill?->name }}
                            @if($item->proficiency_level) · {{ ucfirst($item->proficiency_level) }} @endif
                        </span>
                    @empty
                        <p class="text-sm text-slate-500">No skills added.</p>
                    @endforelse
                </div>
            @else
                <p class="mt-4 text-sm text-slate-500">The applicant has chosen to keep skills private.</p>
            @endif
        </section>

        <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="font-display text-xl font-extrabold">Public Resume</h2>
            <div class="mt-4 space-y-3">
                @forelse($applicant->resumes as $resume)
                    <a href="{{ route('talents.resumes.download', $resume) }}" class="flex items-center justify-between rounded-2xl border border-slate-200 p-4 text-sm font-bold hover:border-brand-300">
                        <span>{{ $resume->title ?: $resume->file_name }}</span><span>Download</span>
                    </a>
                @empty
                    <p class="text-sm text-slate-500">No resume has been made public.</p>
                @endforelse
            </div>
        </section>
    </div>
</div>
@endsection
