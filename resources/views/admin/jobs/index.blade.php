@extends('layouts.admin')
@section('title', 'Job Posts')
@section('page_title', 'Job Posts')
@section('content')
    <div>
        <h2 class="font-display text-3xl font-extrabold">Job Approval & Monitoring</h2>
        <p class="mt-2 text-sm text-slate-500">Review, approve, reject, and feature job posts.</p>
    </div>
    <section class="mt-7 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <form method="GET" class="mb-7 gap-3 flex justify-end"><select name="approval_status"
                class="min-h-12 rounded-xl border border-slate-200 bg-slate-50 px-4 text-sm">
                <option value="">All approvals</option>
                @foreach (['pending', 'approved', 'rejected'] as $s)
                    <option value="{{ $s }}" @selected(request('approval_status') === $s)>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
            <select name="status" class="min-h-12 rounded-xl border border-slate-200 bg-slate-50 px-4 text-sm">
                <option value="">All statuses</option>
                @foreach (['draft', 'published', 'closed', 'archived'] as $s)
                    <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
            <button class="rounded-xl bg-navy-950 px-5 text-sm font-bold text-white">Filter</button>
        </form>
        <div class="overflow-x-auto">
            <div data-datatable-wrapper class="overflow-x-auto">
                <template data-job-table-mic><x-job-search-mic /></template>
                <table data-local-datatable class="min-w-full">
                    <thead>
                        <tr class="border-b border-slate-200 text-left text-xs uppercase text-slate-400">
                            <th class="px-4 py-4">Job</th>
                            <th class="px-4 py-4">Company</th>
                            <th class="px-4 py-4">Status</th>
                            <th class="px-4 py-4">Approval</th>
                            <th class="px-4 py-4">Applicants</th>
                            <th class="px-4 py-4 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($jobs as $job)
                            <tr>
                                <td class="px-4 py-5"><strong class="block text-sm">{{ $job->title }}</strong><small
                                        class="text-xs text-slate-500">{{ $job->reference_no }}</small></td>
                                <td class="px-4 py-5">{{ $job->company?->name }}</td>
                                <td class="px-4 py-5 capitalize">{{ $job->posting_status }}</td>
                                <td class="px-4 py-5 capitalize">{{ $job->approval_status }}</td>
                                <td class="px-4 py-5">{{ $job->applications_count }}</td>
                                <td class="px-4 py-5 text-right"><a href="{{ route('admin.jobs.show', $job) }}"
                                        class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-bold">Review</a>
                                    @if($job->approval_status === 'rejected')<x-delete-action :action="route('admin.jobs.destroy', $job)" />@endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="mt-7"></div>
    </section>
@endsection
