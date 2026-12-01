@extends('layouts.admin')

@section('title', $job->title)
@section('page_title', 'Job Review')

@section('content')

<a
    href="{{ route('admin.jobs.index') }}"
    class="mb-6 inline-flex items-center gap-2 text-sm font-bold text-slate-500"
>
    <i data-lucide="arrow-left" class="size-4"></i>
    Back to jobs
</a>

<div class="grid gap-7 xl:grid-cols-[minmax(0,1fr)_360px]">

    {{-- JOB DETAILS --}}
    <div class="space-y-7">

        {{-- JOB SUMMARY --}}
        <section class="rounded-3xl border border-slate-200 bg-white p-7 shadow-sm">
            <h2 class="font-display text-3xl font-extrabold">
                {{ $job->title }}
            </h2>

            <p class="mt-2 text-sm font-semibold text-brand-600">
                {{ $job->company?->name }}
            </p>

            <div class="mt-5 flex flex-wrap gap-4 text-sm text-slate-500">
                <span>
                    {{ $job->location }}
                </span>

                <span>
                    {{ $job->jobType?->name }}
                </span>

                <span>
                    {{ $job->workSetup?->name }}
                </span>

                <span>
                    {{ $job->salary_display }}
                </span>
            </div>
            <dl class="mt-5 grid gap-3 text-sm sm:grid-cols-3">
                <div><dt class="text-slate-500">Status</dt><dd class="font-bold capitalize">{{ $job->posting_status }}</dd></div>
                <div><dt class="text-slate-500">Closes ({{ config('app.timezone') }})</dt><dd class="font-bold">{{ $job->closes_at?->format('M d, Y g:i A') ?? 'Not specified' }}</dd></div>
                <div><dt class="text-slate-500">Gender Requirement</dt><dd class="font-bold">{{ ucfirst($job->gender_requirement ?? 'No preference') }}</dd></div>
            </dl>
        </section>


        {{-- JOB CONTENT --}}
        @foreach ([
            ['Job Description', $job->description],
            ['Benefits', $job->benefits],
        ] as $section)

            @if ($section[1])
                <section class="rounded-3xl border border-slate-200 bg-white p-7 shadow-sm">

                    <h2 class="font-display text-2xl font-extrabold">
                        {{ $section[0] }}
                    </h2>

                    <div class="mt-4 whitespace-pre-line text-sm leading-8 text-slate-600">
                        {{ $section[1] }}
                    </div>

                </section>
            @endif

        @endforeach

    </div>


    {{-- APPROVAL PANEL --}}
    <aside class="space-y-5">
        @if ($job->posted_by === auth()->id() && in_array($job->posting_status, ['closed', 'expired'], true))
            <section class="space-y-4 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                @if ($job->approval_status === 'approved')
                    <form method="POST" action="{{ route('admin.jobs.reopen', $job) }}" class="space-y-3">
                        @csrf
                        @method('PATCH')
                        <label class="block text-sm font-bold">New Closing Date and Time ({{ config('app.timezone') }})
                            <input type="datetime-local" name="expires_at" value="{{ old('expires_at') }}" required class="mt-2 min-h-12 w-full rounded-xl border border-slate-200 px-3">
                        </label>
                        <button class="rounded-xl bg-brand-700 px-4 py-2 text-sm font-bold text-white">Reopen Job</button>
                    </form>
                @endif
                <x-delete-action :action="route('admin.jobs.destroy', $job)" message="Delete this job? Existing application history will be retained." />
            </section>
        @endif
        <form
            action="{{ route('admin.jobs.approval', $job) }}"
            method="POST"
            class="sticky top-28 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm"
        >
            @csrf
            @method('PATCH')

            <h2 class="font-display text-xl font-extrabold">
                Approval Decision
            </h2>

            <div class="mt-5 space-y-4">

                {{-- APPROVAL STATUS --}}
                <div>
                    <label
                        for="approval_status"
                        class="mb-2 block text-sm font-bold text-slate-700"
                    >
                        Status
                    </label>

                    <select
                        id="approval_status"
                        name="approval_status"
                        class="min-h-12 w-full rounded-xl border border-slate-200 bg-slate-50 px-3 text-sm"
                    >
                        @foreach (['pending', 'approved', 'rejected'] as $status)
                            <option
                                value="{{ $status }}"
                                @selected($job->approval_status === $status)
                            >
                                {{ ucfirst($status) }}
                            </option>
                        @endforeach
                    </select>
                </div>


                {{-- REJECTION REASON --}}
                <div>
                    <label
                        for="rejection_reason"
                        class="mb-2 block text-sm font-bold text-slate-700"
                    >
                        Rejection Reason
                    </label>

                    <textarea
                        id="rejection_reason"
                        name="rejection_reason"
                        rows="4"
                        placeholder="Required when rejected"
                        class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-3 text-sm"
                    >{{ $job->rejection_reason }}</textarea>
                </div>


                {{-- FEATURED --}}
                <label class="flex items-center gap-3 rounded-xl border border-slate-200 p-3 text-sm">
                    <input
                        type="checkbox"
                        name="is_featured"
                        value="1"
                        @checked($job->is_featured)
                        class="size-4 rounded text-brand-600"
                    >

                    <span class="font-semibold">
                        Featured
                    </span>
                </label>


                {{-- URGENT --}}
                <label class="flex items-center gap-3 rounded-xl border border-slate-200 p-3 text-sm">
                    <input
                        type="checkbox"
                        name="is_urgent"
                        value="1"
                        @checked($job->is_urgent)
                        class="size-4 rounded text-brand-600"
                    >

                    <span class="font-semibold">
                        Urgent
                    </span>
                </label>


                {{-- SUBMIT --}}
                <button
                    type="submit"
                    class="flex min-h-12 w-full items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-brand-600 to-fuchsia-600 px-4 text-sm font-bold text-white"
                >
                    <i data-lucide="save" class="size-4"></i>
                    Save Decision
                </button>

            </div>
        </form>
    </aside>

</div>

@endsection