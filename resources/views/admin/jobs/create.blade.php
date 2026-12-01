@extends('layouts.admin')

@section('title', 'Create Job Listing')
@section('page_title', 'Create Job Listing')

@section('content')
<div class="mx-auto max-w-7xl">
    <div class="mb-7 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <a
                href="{{ route('admin.jobs.index') }}"
                class="mb-4 inline-flex items-center gap-2 text-sm font-bold text-slate-500 transition hover:text-brand-600"
            >
                <i data-lucide="arrow-left" class="size-4"></i>
                Back to Job Posts
            </a>

            <span class="block text-xs font-extrabold uppercase tracking-[.22em] text-brand-600">
                Job Management
            </span>

            <h2 class="mt-2 font-display text-3xl font-extrabold text-slate-950">
                Create Job Listing
            </h2>

            <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-500">
                Create a job listing on behalf of a company. Admin-created jobs are automatically approved.
            </p>
        </div>

        <span class="inline-flex w-fit items-center gap-2 rounded-full bg-emerald-50 px-4 py-2 text-xs font-extrabold text-emerald-700">
            <i data-lucide="shield-check" class="size-4"></i>
            Admin Posting
        </span>
    </div>

    @if ($errors->any())
        <div class="mb-6 rounded-2xl border border-rose-200 bg-rose-50 p-5 text-rose-800">
            <div class="flex items-start gap-3">
                <i data-lucide="circle-alert" class="mt-0.5 size-5 shrink-0"></i>

                <div>
                    <p class="font-extrabold">
                        Please check the information below.
                    </p>

                    <ul class="mt-2 list-disc space-y-1 pl-5 text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    <form
        action="{{ route('admin.jobs.store') }}"
        method="POST"
    >
        @csrf

        @include('admin.jobs._form')
    </form>

    {{-- Modal must stay outside the main job form. --}}
    @include('admin.jobs._company_modal')
    <x-job-skill-modal :action="route('admin.jobs.skills.quick-store')" />
</div>
@endsection
