@extends('layouts.admin')
@section('title','Application Details')
@section('page_title','Application Details')
@section('content')
<x-application-conversation-link :application="$application" />
<x-interview-details :application="$application" />
<a href="{{ route('admin.applications.index') }}" class="mb-6 inline-flex items-center gap-2 text-sm font-bold text-slate-500"><i data-lucide="arrow-left" class="size-4"></i>Back to applications</a>
<div class="grid items-start gap-7 xl:grid-cols-[minmax(0,1fr)_380px]">
<section class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
<h2 class="font-display text-3xl font-extrabold">{{ $application->applicant?->full_name }}</h2><p class="mt-2 text-brand-600">{{ $application->job?->title }} at {{ $application->job?->company?->name }}</p><div class="mt-7 grid gap-5 sm:grid-cols-2"><div><small class="text-slate-400">Application No.</small><p class="font-bold">{{ $application->application_no }}</p></div><div><small class="text-slate-400">Status</small><p class="font-bold capitalize">{{ str_replace('_',' ',$application->status) }}</p></div><div><small class="text-slate-400">Applied</small><p class="font-bold">{{ $application->applied_at?->format('M d, Y') }}</p></div><div><small class="text-slate-400">Expected Salary</small><p class="font-bold">{{ $application->expected_salary ? ($siteSettings['currency'] ?? 'PHP').' '.number_format($application->expected_salary,2) : 'Not specified' }}</p></div></div></section>
<aside class="space-y-6">
    <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <h2 class="font-display text-xl font-extrabold">Applicant Contact</h2>
        <p class="mt-4 break-words font-bold">{{ $application->applicant?->email }}</p>
        <p class="mt-2 text-sm text-slate-500">{{ $application->applicant?->phone }}</p>
        @if ($application->resume)
            <a href="{{ route('applications.resumes.view', $application) }}" class="mt-5 inline-flex rounded-xl border border-brand-200 px-4 py-2 text-sm font-bold text-brand-700">View Resume</a>
        @endif
    </section>

    @if ($application->job?->posted_by === auth()->id())
        <x-application-status-form :application="$application" :action="route('admin.applications.status', $application)" />
    @endif
</aside>
</div>
@endsection
