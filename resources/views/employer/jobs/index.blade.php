@extends('layouts.employer')

@section('title', 'Job Posts')
@section('page_title', 'Job Posts')

@section('content')
<div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <h2 class="font-display text-3xl font-extrabold">Manage Job Posts</h2>
        <p class="mt-2 text-sm text-slate-500">Create, publish, and monitor your company’s job openings.</p>
    </div>

    <x-employer.post-job-link :open-on-load="!$company" class="inline-flex min-h-12 items-center gap-2 rounded-xl bg-gradient-to-r from-brand-600 to-fuchsia-600 px-5 text-sm font-extrabold text-white shadow-lg">
        <i data-lucide="plus" class="size-4"></i>
        Create Job
    </x-employer.post-job-link>
</div>

<section class="mt-7 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
    <form method="GET" class="mb-6 flex flex-col gap-3 sm:flex-row">
        <select name="status" class="min-h-12 rounded-xl border border-slate-200 bg-slate-50 px-4 text-sm">
            <option value="">All statuses</option>
            @foreach (['draft', 'published', 'closed', 'expired', 'archived'] as $status)
                <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>
            @endforeach
        </select>

        <select name="approval_status" class="min-h-12 rounded-xl border border-slate-200 bg-slate-50 px-4 text-sm">
            <option value="">All approval states</option>
            @foreach (['pending', 'approved', 'rejected'] as $status)
                <option value="{{ $status }}" @selected(request('approval_status') === $status)>{{ ucfirst($status) }}</option>
            @endforeach
        </select>

        <button class="min-h-12 rounded-xl bg-navy-950 px-5 text-sm font-bold text-white">Filter</button>
    </form>

    @if ($jobs->isNotEmpty())
        <div class="overflow-x-auto">
            <div data-datatable-wrapper class="overflow-x-auto">
                <template data-job-table-mic><x-job-search-mic /></template>
                <table data-local-datatable class="min-w-full">
                <thead>
                    <tr class="border-b border-slate-200 text-left text-xs uppercase tracking-wider text-slate-400">
                        <th class="px-4 py-4">Job</th>
                        <th class="px-4 py-4">Status</th>
                        <th class="px-4 py-4">Approval</th>
                        <th class="px-4 py-4">Applicants</th>
                        <th class="px-4 py-4">Published</th>
                        <th class="px-4 py-4 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($jobs as $job)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-5">
                                <strong class="block text-sm">{{ $job->title }}</strong>
                                <small class="text-xs text-slate-500">{{ $job->reference_no }}</small>
                            </td>
                            <td class="px-4 py-5"><span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-bold capitalize text-blue-700">{{ $job->posting_status }}</span></td>
                            <td class="px-4 py-5"><span class="rounded-full bg-brand-50 px-3 py-1 text-xs font-bold capitalize text-brand-700">{{ $job->approval_status }}</span></td>
                            <td class="px-4 py-5 text-sm font-bold">{{ $job->applications_count }}</td>
                            <td class="px-4 py-5 text-sm text-slate-500">{{ $job->published_at?->format('M d, Y') ?? 'Not published' }}</td>
                            <td class="px-4 py-5 text-right">
                                <a href="{{ route('employer.jobs.show', $job) }}" class="inline-flex min-h-10 items-center rounded-xl border border-slate-200 px-4 text-sm font-bold text-slate-600 hover:border-brand-300 hover:text-brand-600">View</a>
                                @if($job->approval_status === 'rejected' || in_array($job->posting_status, ['closed', 'expired'], true))
                                    <x-delete-action :action="route('employer.jobs.destroy', $job)" message="Are you sure you want to delete this job? Existing application history will be retained." />
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table></div>
        </div>

        <div class="mt-7"></div>
    @else
        <div class="rounded-3xl border border-dashed border-slate-300 bg-slate-50 p-14 text-center">
            <i data-lucide="briefcase-business" class="mx-auto size-12 text-brand-500"></i>
            <h3 class="mt-5 font-display text-xl font-extrabold">No job posts found</h3>
            <p class="mt-2 text-sm text-slate-500">Create your first job opening to start receiving applications.</p>
        </div>
    @endif
</section>
@endsection
