@extends('layouts.applicant')

@section('title', 'My Applications')
@section('page_title', 'My Applications')

@section('content')
<section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div>
            <h2 class="font-display text-2xl font-extrabold">Application History</h2>
            <p class="mt-1 text-sm text-slate-500">Review and monitor every job application.</p>
        </div>

        <form method="GET" class="flex flex-col gap-3 sm:flex-row">
            <select name="status" class="min-h-12 rounded-xl border border-slate-200 bg-slate-50 px-4 text-sm outline-none focus:border-brand-500 focus:ring-4 focus:ring-brand-100">
                <option value="">All Statuses</option>
                @foreach (['submitted', 'under_review', 'shortlisted', 'interview', 'offered', 'hired', 'rejected', 'withdrawn'] as $status)
                    <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucwords(str_replace('_', ' ', $status)) }}</option>
                @endforeach
            </select>

            <button class="min-h-12 rounded-xl bg-navy-950 px-5 text-sm font-bold text-white">Filter</button>
        </form>
    </div>

    @if ($applications->isNotEmpty())
        <div class="mt-7 overflow-x-auto">
            <div data-datatable-wrapper class="overflow-x-auto"><table data-local-datatable class="min-w-full">
                <thead>
                    <tr class="border-b border-slate-200 text-left text-xs uppercase tracking-wider text-slate-400">
                        <th class="px-4 py-4">Job</th>
                        <th class="px-4 py-4">Applied</th>
                        <th class="px-4 py-4">Status</th>
                        <th class="px-4 py-4">Resume</th>
                        <th class="px-4 py-4 text-right">Action</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @foreach ($applications as $application)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-5">
                                <div class="flex items-center gap-3">
                                    <span class="grid size-11 shrink-0 place-items-center rounded-xl bg-brand-50 font-display font-extrabold text-brand-700">
                                        {{ strtoupper(substr($application->job?->company?->name ?? 'J', 0, 1)) }}
                                    </span>
                                    <div>
                                        <strong class="block text-sm">{{ $application->job?->title }}</strong>
                                        <small class="text-xs text-slate-500">{{ $application->job?->company?->name }}</small>
                                    </div>
                                </div>
                            </td>

                            <td class="px-4 py-5 text-sm text-slate-500">{{ $application->applied_at?->format('M d, Y') }}</td>

                            <td class="px-4 py-5">
                                <span class="inline-flex rounded-full bg-brand-50 px-3 py-1 text-xs font-bold capitalize text-brand-700">
                                    {{ str_replace('_', ' ', $application->status) }}
                                </span>
                            </td>

                            <td class="px-4 py-5 text-sm text-slate-500">
                                @if ($application->resume)
                                    <a href="{{ route('applications.resumes.view', $application) }}" class="font-semibold text-brand-700 hover:underline">{{ $application->resume->title ?: 'View Resume' }}</a>
                                @else
                                    No resume
                                @endif
                            </td>

                            <td class="px-4 py-5 text-right">
                                <a href="{{ route('applicant.applications.show', $application) }}" class="inline-flex min-h-10 items-center gap-2 rounded-xl border border-slate-200 px-4 text-sm font-bold text-slate-600 hover:border-brand-300 hover:text-brand-600">
                                    View
                                    <i data-lucide="arrow-right" class="size-4"></i>
                                </a>
                                @if ($application->status !== 'hired')
                                    <x-delete-action :action="route('applicant.applications.destroy', $application)" message="Are you sure you want to remove this application from your history? Employer and Admin records will be retained." />
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table></div>
        </div>

        <div class="mt-7"></div>
    @else
        <div class="mt-7 rounded-3xl border border-dashed border-slate-300 bg-slate-50 p-14 text-center">
            <i data-lucide="file-search" class="mx-auto size-12 text-brand-500"></i>
            <h3 class="mt-5 font-display text-xl font-extrabold">No applications found</h3>
            <p class="mt-2 text-sm text-slate-500">Start applying to jobs that match your goals.</p>
            <a href="{{ route('jobs.index') }}" class="mt-5 inline-flex min-h-12 items-center rounded-xl bg-gradient-to-r from-brand-600 to-fuchsia-600 px-5 text-sm font-extrabold text-white">Browse Jobs</a>
        </div>
    @endif
</section>
@endsection
