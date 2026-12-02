@extends('layouts.admin')
@section('title','Applications')
@section('page_title','Applications')

@section('content')
<div>
    <h2 class="font-display text-3xl font-extrabold">Application Monitoring</h2>
    <p class="mt-2 text-sm text-slate-500">Monitor applications across all employers and administrator job posts.</p>
</div>

<section class="mt-7 rounded-3xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6">
    <form method="GET" class="mb-5 flex justify-end">
        <select name="status" aria-label="Application status" onchange="this.form.submit()"
            class="min-h-12 w-full sm:w-56 rounded-xl border border-slate-200 bg-slate-50 px-4 text-sm">
            <option value="">All statuses</option>
            @foreach(['submitted','under_review','shortlisted','interview','offered','hired','rejected','withdrawn'] as $status)
                <option value="{{ $status }}" @selected(request('status') === $status)>
                    {{ ucwords(str_replace('_',' ',$status)) }}
                </option>
            @endforeach
        </select>
    </form>

    <div data-datatable-wrapper class="overflow-x-auto">
        <table data-local-datatable class="min-w-full">
            <thead>
                <tr class="border-b border-slate-200 text-left text-xs uppercase text-slate-400">
                    <th class="px-4 py-4">Applicant</th>
                    <th class="px-4 py-4">Job</th>
                    <th class="px-4 py-4">Company</th>
                    <th class="px-4 py-4">Status</th>
                    <th class="px-4 py-4">Applied</th>
                    <th class="px-4 py-4 text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($applications as $application)
                    <tr>
                        <td class="px-4 py-5">
                            <strong class="block text-sm">{{ $application->applicant?->full_name }}</strong>
                            <small class="text-xs text-slate-500">{{ $application->applicant?->email }}</small>
                        </td>
                        <td class="px-4 py-5 text-sm font-semibold">{{ $application->job?->title }}</td>
                        <td class="px-4 py-5 text-sm text-slate-500">{{ $application->job?->company?->name }}</td>
                        <td class="px-4 py-5">
                            <span class="rounded-full bg-brand-50 px-3 py-1 text-xs font-bold capitalize text-brand-700">
                                {{ str_replace('_',' ',$application->status) }}
                            </span>
                        </td>
                        <td class="px-4 py-5 text-sm text-slate-500">{{ $application->applied_at?->format('M d, Y') }}</td>
                        <td class="px-4 py-5 text-right">
                            <a href="{{ route('admin.applications.show',$application) }}"
                               class="inline-flex min-h-10 items-center rounded-xl border border-slate-200 px-4 text-sm font-bold">{{ $application->job?->posted_by === auth()->id() ? 'Manage' : 'View' }}</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-8 text-center text-sm text-slate-500">No applications match the selected filters.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
