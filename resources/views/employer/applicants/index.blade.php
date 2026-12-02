@extends('layouts.employer')

@section('title', 'Applicants')
@section('page_title', 'Applicants')

@section('content')
<div>
    <h2 class="font-display text-3xl font-extrabold">Manage Applicants</h2>
    <p class="mt-2 text-sm text-slate-500">Review candidates and update their application progress.</p>
</div>

@if (!$company)
    <div x-data class="mt-6">
        <a href="{{ route('employer.company.edit') }}" @click.prevent="$refs.setupDialog.showModal()" aria-haspopup="dialog"
            class="inline-flex min-h-11 items-center rounded-xl bg-brand-700 px-4 text-sm font-bold text-white">Company Setup</a>
        <x-employer.company-setup-dialog message="Set up your company profile before reviewing applicants." :open-on-load="true" />
    </div>
@else
<section class="mt-7 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
    <form method="GET" class="mb-7 flex flex-col justify-end gap-3 md:flex-row">
        <select name="job_id"
            onchange="this.form.submit()"
            class="min-h-12 rounded-xl border border-slate-200 bg-slate-50 px-4 text-sm md:min-w-72">
            <option value="">All job posts</option>
            @foreach ($jobs as $job)
                <option value="{{ $job->id }}" @selected((string) request('job_id') === (string) $job->id)>
                    {{ $job->title }}
                </option>
            @endforeach
        </select>

        <select name="status"
            onchange="this.form.submit()"
            class="min-h-12 rounded-xl border border-slate-200 bg-slate-50 px-4 text-sm">
            <option value="">All statuses</option>
            @foreach (['submitted', 'under_review', 'shortlisted', 'interview', 'offered', 'hired', 'rejected'] as $status)
                <option value="{{ $status }}" @selected(request('status') === $status)>
                    {{ ucwords(str_replace('_', ' ', $status)) }}
                </option>
            @endforeach
        </select>
    </form>

    <div class="overflow-x-auto">
        <div data-datatable-wrapper class="overflow-x-auto">
            <table data-local-datatable class="min-w-full">
                <thead>
                    <tr class="border-b border-slate-200 text-left text-xs uppercase text-slate-400">
                        <th class="px-4 py-4">Applicant</th>
                        <th class="px-4 py-4">Applied For</th>
                        <th class="px-4 py-4">Status</th>
                        <th class="px-4 py-4">Applied Date</th>
                        <th class="px-4 py-4 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($applications as $application)
                        <tr>
                            <td class="px-4 py-5">
                                <div class="flex items-center gap-3">
                                    <span class="grid size-11 shrink-0 place-items-center overflow-hidden rounded-xl bg-brand-50 font-display font-extrabold text-brand-700">
                                        @if ($application->applicant?->avatar)
                                            <img src="{{ asset('storage/'.$application->applicant->avatar) }}"
                                                alt="{{ $application->applicant?->full_name }}"
                                                class="h-full w-full object-cover">
                                        @else
                                            {{ strtoupper(substr($application->applicant?->first_name ?? 'A', 0, 1)) }}
                                        @endif
                                    </span>
                                    <div>
                                        <strong class="block text-sm">{{ $application->applicant?->full_name }}</strong>
                                        <small class="text-xs text-slate-500">
                                            {{ $application->applicant?->applicantProfile?->headline ?? 'Applicant' }}
                                        </small>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-5 text-sm font-semibold text-slate-700">
                                {{ $application->job?->title }}
                            </td>
                            <td class="px-4 py-5">
                                <span class="rounded-full bg-brand-50 px-3 py-1 text-xs font-bold capitalize text-brand-700">
                                    {{ str_replace('_', ' ', $application->status) }}
                                </span>
                            </td>
                            <td class="px-4 py-5 text-sm text-slate-500">
                                {{ $application->applied_at?->format('M d, Y') }}
                            </td>
                            <td class="px-4 py-5 text-right">
                                <a href="{{ route('employer.applicants.show', $application) }}"
                                    class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-bold">
                                    View
                                </a>
                                @if($application->status === 'rejected')
                                    <x-delete-action :action="route('employer.applicants.destroy', $application)" message="Are you sure you want to remove this rejected application from your list? Applicant and Admin records will be retained." />
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-7"></div>
</section>
@endif
@endsection
