@extends('layouts.applicant')

@section('title', 'Saved Jobs')
@section('page_title', 'Saved Jobs')

@section('content')
<div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <h2 class="font-display text-3xl font-extrabold">Your Saved Opportunities</h2>
        <p class="mt-2 text-sm text-slate-500">Review the jobs you saved for later.</p>
    </div>

    <a href="{{ route('jobs.index') }}" class="inline-flex min-h-12 items-center gap-2 rounded-xl bg-gradient-to-r from-brand-600 to-fuchsia-600 px-5 text-sm font-extrabold text-white shadow-lg">
        <i data-lucide="search" class="size-4"></i>
        Find More Jobs
    </a>
</div>

@if ($savedJobs->isNotEmpty())
    <div class="mt-7 grid gap-5 md:grid-cols-2 xl:grid-cols-3">
        
<div data-datatable-wrapper class="overflow-x-auto rounded-2xl border border-slate-200 bg-white">
    <table data-local-datatable class="min-w-full">
        <thead>
            <tr class="border-b border-slate-200 text-left text-xs uppercase text-slate-400">
                <th class="px-4 py-4">Saved Jobs</th>
                <th class="px-4 py-4 text-right">Details / Action</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach($savedJobs as $savedJob)
                <tr>
                    <td class="px-4 py-5 align-top">
                        <div class="text-sm font-semibold text-slate-900">
                            {'{'} $savedJob->title ?? $savedJob->name ?? $savedJob->full_name ?? $savedJob->reference_no ?? 'Record' {'}'}
                        </div>
                    </td>
                    <td class="px-4 py-5 align-top">

            <article class="relative">
                <x-public-job-card :job="$savedJob->job" />

                <form action="{{ route('applicant.saved-jobs.destroy', $savedJob) }}" method="POST" class="absolute right-4 top-4">
                    @csrf
                    @method('DELETE')
                    <button class="grid size-10 place-items-center rounded-xl bg-white text-rose-600 shadow-lg hover:bg-rose-50" title="Remove saved job">
                        <i data-lucide="bookmark-x" class="size-5"></i>
                    </button>
                </form>
            </article>
        
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

    </div>

    <div class="mt-8"></div>
@else
    <div class="mt-7 rounded-3xl border border-dashed border-slate-300 bg-white p-16 text-center">
        <i data-lucide="bookmark" class="mx-auto size-12 text-brand-500"></i>
        <h3 class="mt-5 font-display text-2xl font-extrabold">No saved jobs yet</h3>
        <p class="mx-auto mt-3 max-w-md text-sm leading-7 text-slate-500">Save jobs that interest you so you can return to them later.</p>
    </div>
@endif
@endsection
