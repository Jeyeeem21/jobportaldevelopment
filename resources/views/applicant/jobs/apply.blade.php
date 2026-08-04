@extends('layouts.applicant')

@section('title', 'Apply for '.$job->title)
@section('page_title', 'Apply for a Job')

@section('content')
<div
    x-data="{
        step: 1,
        resumeId: '{{ old('resume_id', $defaultResume?->id) }}',
        coverLetter: @js(old('cover_letter', '')),
        expectedSalary: '{{ old('expected_salary') }}',
        noticePeriod: '{{ old('notice_period_days') }}',
        availableDate: '{{ old('available_start_date') }}',
        confirmed: {{ old('confirmation') ? 'true' : 'false' }},
        submitting: false,

        nextStep() {
            if (this.step === 2 && !this.resumeId) {
                return;
            }

            if (this.step < 4) {
                this.step++;
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }
        },

        previousStep() {
            if (this.step > 1) {
                this.step--;
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }
        }
    }"
    class="mx-auto max-w-5xl"
>
    <a
        href="{{ route('jobs.show', $job) }}"
        class="mb-6 inline-flex items-center gap-2 text-sm font-bold text-slate-500 hover:text-brand-600"
    >
        <i data-lucide="arrow-left" class="size-4"></i>
        Back to job details
    </a>

    {{-- Progress --}}
    <section class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
        <div class="grid grid-cols-4 gap-2">
            @foreach ([
                [1, 'Review Job', 'briefcase-business'],
                [2, 'Resume', 'file-text'],
                [3, 'Details', 'notebook-pen'],
                [4, 'Confirm', 'circle-check-big'],
            ] as [$number, $label, $icon])
                <div class="relative text-center">
                    @if ($number < 4)
                        <span
                            class="absolute left-1/2 top-5 h-0.5 w-full"
                            :class="step > {{ $number }} ? 'bg-brand-500' : 'bg-slate-200'"
                        ></span>
                    @endif

                    <div
                        class="relative mx-auto grid size-10 place-items-center rounded-full border-2 transition"
                        :class="step >= {{ $number }}
                            ? 'border-brand-600 bg-brand-600 text-white'
                            : 'border-slate-200 bg-white text-slate-400'"
                    >
                        <i data-lucide="{{ $icon }}" class="size-4"></i>
                    </div>

                    <p
                        class="mt-3 hidden text-xs font-bold sm:block"
                        :class="step >= {{ $number }} ? 'text-brand-700' : 'text-slate-400'"
                    >
                        {{ $label }}
                    </p>
                </div>
            @endforeach
        </div>
    </section>

    <form
        action="{{ route('applicant.jobs.apply.store', $job) }}"
        method="POST"
        class="mt-6"
        @submit="submitting = true"
    >
        @csrf

        {{-- Step 1 --}}
        <div x-show="step === 1" x-transition>
            <section class="overflow-hidden rounded-[2rem] border border-slate-200 bg-white shadow-sm">
                <div class="bg-gradient-to-br from-navy-950 via-[#102d65] to-brand-800 p-7 text-white sm:p-9">
                    <div class="flex flex-col gap-6 sm:flex-row sm:items-center">
                        <div class="grid size-20 shrink-0 place-items-center overflow-hidden rounded-3xl border border-white/15 bg-white/10">
                            @if ($job->company?->logo)
                                <img
                                    src="{{ asset('storage/'.$job->company->logo) }}"
                                    alt="{{ $job->company->name }}"
                                    class="h-full w-full object-cover"
                                >
                            @else
                                <span class="font-display text-3xl font-extrabold">
                                    {{ strtoupper(substr($job->company?->name ?? 'J', 0, 1)) }}
                                </span>
                            @endif
                        </div>

                        <div class="min-w-0 flex-1">
                            <span class="text-xs font-extrabold uppercase tracking-[0.2em] text-cyan-300">
                                Application Step 1
                            </span>

                            <h2 class="mt-2 font-display text-3xl font-extrabold">
                                {{ $job->title }}
                            </h2>

                            <p class="mt-2 text-sm font-semibold text-brand-200">
                                {{ $job->company?->name }}
                            </p>

                            <div class="mt-5 flex flex-wrap gap-4 text-sm text-slate-300">
                                <span class="inline-flex items-center gap-2">
                                    <i data-lucide="map-pin" class="size-4"></i>
                                    {{ $job->location ?: 'Location not specified' }}
                                </span>

                                <span class="inline-flex items-center gap-2">
                                    <i data-lucide="briefcase" class="size-4"></i>
                                    {{ $job->jobType?->name }}
                                </span>

                                <span class="inline-flex items-center gap-2">
                                    <i data-lucide="laptop" class="size-4"></i>
                                    {{ $job->workSetup?->name }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="grid gap-7 p-6 sm:p-8 lg:grid-cols-[minmax(0,1fr)_300px]">
                    <div>
                        <h3 class="font-display text-xl font-extrabold">
                            Before you apply
                        </h3>

                        <div class="mt-5 grid gap-4">
                            @foreach ([
                                ['circle-user-round', 'Check your profile', 'Make sure your contact details and professional information are updated.'],
                                ['file-check-2', 'Prepare your resume', 'Select the resume that best matches this role.'],
                                ['notebook-pen', 'Write a focused application', 'Add a short cover letter explaining why you fit the position.'],
                                ['shield-check', 'Review before submitting', 'Applications cannot be duplicated for the same job.'],
                            ] as [$icon, $title, $description])
                                <div class="flex gap-4 rounded-2xl bg-slate-50 p-4">
                                    <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-brand-50 text-brand-600">
                                        <i data-lucide="{{ $icon }}" class="size-5"></i>
                                    </span>

                                    <div>
                                        <strong class="block text-sm">{{ $title }}</strong>
                                        <p class="mt-1 text-xs leading-5 text-slate-500">
                                            {{ $description }}
                                        </p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <aside class="rounded-3xl border border-slate-200 bg-slate-50 p-5">
                        <h3 class="font-display text-lg font-extrabold">
                            Job Summary
                        </h3>

                        <div class="mt-5 grid gap-4 text-sm">
                            <div>
                                <small class="text-slate-400">Salary</small>
                                <p class="mt-1 font-bold">{{ $job->salary_display }}</p>
                            </div>

                            <div>
                                <small class="text-slate-400">Experience</small>
                                <p class="mt-1 font-bold">
                                    {{ $job->experienceLevel?->name ?? 'Not specified' }}
                                </p>
                            </div>

                            <div>
                                <small class="text-slate-400">Education</small>
                                <p class="mt-1 font-bold">
                                    {{ $job->educationLevel?->name ?? 'Not specified' }}
                                </p>
                            </div>

                            <div>
                                <small class="text-slate-400">Deadline</small>
                                <p class="mt-1 font-bold">
                                    {{ $job->application_deadline?->format('M d, Y') ?? 'Open until filled' }}
                                </p>
                            </div>
                        </div>
                    </aside>
                </div>
            </section>
        </div>

        {{-- Step 2 --}}
        <div x-cloak x-show="step === 2" x-transition>
            <section class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
                <span class="text-xs font-extrabold uppercase tracking-[0.2em] text-brand-600">
                    Application Step 2
                </span>

                <h2 class="mt-2 font-display text-3xl font-extrabold">
                    Select your resume
                </h2>

                <p class="mt-2 text-sm text-slate-500">
                    Choose the resume that will be sent to {{ $job->company?->name }}.
                </p>

                <div class="mt-7 grid gap-4">
                    @foreach ($resumes as $resume)
                        <label
                            class="relative flex cursor-pointer flex-col gap-4 rounded-3xl border-2 p-5 transition sm:flex-row sm:items-center"
                            :class="String(resumeId) === '{{ $resume->id }}'
                                ? 'border-brand-500 bg-brand-50/60'
                                : 'border-slate-200 hover:border-brand-200'"
                        >
                            <input
                                type="radio"
                                name="resume_id"
                                value="{{ $resume->id }}"
                                x-model="resumeId"
                                class="sr-only"
                            >

                            <span class="grid size-14 shrink-0 place-items-center rounded-2xl bg-white text-brand-600 shadow-sm">
                                <i data-lucide="file-text" class="size-6"></i>
                            </span>

                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h3 class="font-display text-lg font-extrabold">
                                        {{ $resume->title ?? $resume->file_name ?? 'Resume' }}
                                    </h3>

                                    @if ($resume->is_default)
                                        <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-bold text-emerald-700">
                                            Default
                                        </span>
                                    @endif
                                </div>

                                <p class="mt-1 text-sm text-slate-500">
                                    Updated {{ $resume->updated_at->diffForHumans() }}
                                </p>
                            </div>

                            <span
                                class="grid size-7 place-items-center rounded-full border-2"
                                :class="String(resumeId) === '{{ $resume->id }}'
                                    ? 'border-brand-600 bg-brand-600 text-white'
                                    : 'border-slate-300 text-transparent'"
                            >
                                <i data-lucide="check" class="size-4"></i>
                            </span>
                        </label>
                    @endforeach
                </div>

                <a
                    href="{{ route('applicant.resumes.index') }}"
                    class="mt-5 inline-flex items-center gap-2 text-sm font-bold text-brand-600"
                >
                    <i data-lucide="plus" class="size-4"></i>
                    Manage or upload another resume
                </a>
            </section>
        </div>

        {{-- Step 3 --}}
        <div x-cloak x-show="step === 3" x-transition>
            <section class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
                <span class="text-xs font-extrabold uppercase tracking-[0.2em] text-brand-600">
                    Application Step 3
                </span>

                <h2 class="mt-2 font-display text-3xl font-extrabold">
                    Application details
                </h2>

                <p class="mt-2 text-sm text-slate-500">
                    Provide additional information to support your application.
                </p>

                <div class="mt-7 grid gap-6">
                    <div>
                        <div class="flex items-center justify-between gap-3">
                            <label for="cover_letter" class="text-sm font-bold">
                                Cover Letter
                            </label>

                            <small
                                class="text-xs"
                                :class="coverLetter.length > 5000 ? 'text-rose-600' : 'text-slate-400'"
                                x-text="`${coverLetter.length}/5000`"
                            ></small>
                        </div>

                        <textarea
                            id="cover_letter"
                            name="cover_letter"
                            rows="10"
                            maxlength="5000"
                            x-model="coverLetter"
                            placeholder="Introduce yourself, explain why you are interested in this role, and highlight relevant experience..."
                            class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-4 text-sm leading-7 outline-none focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-100"
                        ></textarea>
                    </div>

                    <div class="grid gap-5 sm:grid-cols-3">
                        <div>
                            <label class="mb-2 block text-sm font-bold">
                                Expected Monthly Salary
                            </label>

                            <input
                                name="expected_salary"
                                type="number"
                                min="0"
                                step="0.01"
                                x-model="expectedSalary"
                                placeholder="Optional"
                                class="min-h-13 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm outline-none focus:border-brand-500 focus:ring-4 focus:ring-brand-100"
                            >
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-bold">
                                Notice Period
                            </label>

                            <div class="relative">
                                <input
                                    name="notice_period_days"
                                    type="number"
                                    min="0"
                                    max="365"
                                    x-model="noticePeriod"
                                    placeholder="0"
                                    class="min-h-13 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 pr-14 text-sm outline-none focus:border-brand-500 focus:ring-4 focus:ring-brand-100"
                                >

                                <span class="absolute inset-y-0 right-4 flex items-center text-xs text-slate-400">
                                    days
                                </span>
                            </div>
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-bold">
                                Available Start Date
                            </label>

                            <input
                                name="available_start_date"
                                type="date"
                                min="{{ now()->format('Y-m-d') }}"
                                x-model="availableDate"
                                class="min-h-13 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm outline-none focus:border-brand-500 focus:ring-4 focus:ring-brand-100"
                            >
                        </div>
                    </div>
                </div>
            </section>
        </div>

        {{-- Step 4 --}}
        <div x-cloak x-show="step === 4" x-transition>
            <section class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
                <span class="text-xs font-extrabold uppercase tracking-[0.2em] text-brand-600">
                    Application Step 4
                </span>

                <h2 class="mt-2 font-display text-3xl font-extrabold">
                    Review and submit
                </h2>

                <p class="mt-2 text-sm text-slate-500">
                    Check your application before sending it to the employer.
                </p>

                <div class="mt-7 grid gap-5">
                    <article class="rounded-3xl border border-slate-200 p-5">
                        <small class="text-xs font-bold uppercase tracking-wider text-slate-400">
                            Applying For
                        </small>

                        <h3 class="mt-2 font-display text-xl font-extrabold">
                            {{ $job->title }}
                        </h3>

                        <p class="mt-1 text-sm font-semibold text-brand-600">
                            {{ $job->company?->name }}
                        </p>
                    </article>

                    <article class="rounded-3xl border border-slate-200 p-5">
                        <small class="text-xs font-bold uppercase tracking-wider text-slate-400">
                            Selected Resume
                        </small>

                        <template x-for="resume in @js($resumes->map(fn ($resume) => [
                            'id' => (string) $resume->id,
                            'title' => $resume->title ?? $resume->file_name ?? 'Resume',
                        ])->values())" :key="resume.id">
                            <p
                                x-show="String(resumeId) === resume.id"
                                class="mt-2 font-bold"
                                x-text="resume.title"
                            ></p>
                        </template>
                    </article>

                    <article class="rounded-3xl border border-slate-200 p-5">
                        <small class="text-xs font-bold uppercase tracking-wider text-slate-400">
                            Cover Letter
                        </small>

                        <p
                            class="mt-3 whitespace-pre-line text-sm leading-7 text-slate-600"
                            x-text="coverLetter || 'No cover letter added.'"
                        ></p>
                    </article>

                    <article class="grid gap-4 rounded-3xl border border-slate-200 p-5 sm:grid-cols-3">
                        <div>
                            <small class="text-xs text-slate-400">Expected Salary</small>
                            <p class="mt-1 font-bold" x-text="expectedSalary ? `₱${Number(expectedSalary).toLocaleString()}` : 'Not specified'"></p>
                        </div>

                        <div>
                            <small class="text-xs text-slate-400">Notice Period</small>
                            <p class="mt-1 font-bold" x-text="noticePeriod ? `${noticePeriod} days` : 'Not specified'"></p>
                        </div>

                        <div>
                            <small class="text-xs text-slate-400">Available Date</small>
                            <p class="mt-1 font-bold" x-text="availableDate || 'Not specified'"></p>
                        </div>
                    </article>

                    <label class="flex cursor-pointer items-start gap-4 rounded-3xl border border-brand-200 bg-brand-50 p-5">
                        <input
                            type="checkbox"
                            name="confirmation"
                            value="1"
                            x-model="confirmed"
                            class="mt-1 size-5 rounded border-brand-300 text-brand-600 focus:ring-brand-500"
                        >

                        <span>
                            <strong class="block text-sm text-brand-900">
                                I confirm that the information in this application is accurate.
                            </strong>

                            <small class="mt-1 block leading-6 text-brand-700">
                                I understand that the employer will receive my selected resume, profile information, and the details entered above.
                            </small>
                        </span>
                    </label>
                </div>
            </section>
        </div>

        {{-- Navigation --}}
        <div class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:justify-between">
            <button
                x-show="step > 1"
                type="button"
                @click="previousStep()"
                class="inline-flex min-h-13 items-center justify-center gap-2 rounded-2xl border border-slate-200 bg-white px-6 text-sm font-extrabold text-slate-600"
            >
                <i data-lucide="arrow-left" class="size-4"></i>
                Previous
            </button>

            <span x-show="step === 1"></span>

            <button
                x-show="step < 4"
                type="button"
                @click="nextStep()"
                :disabled="step === 2 && !resumeId"
                :class="step === 2 && !resumeId ? 'cursor-not-allowed opacity-50' : ''"
                class="inline-flex min-h-13 items-center justify-center gap-2 rounded-2xl bg-gradient-to-r from-brand-600 to-fuchsia-600 px-7 text-sm font-extrabold text-white shadow-lg"
            >
                Continue
                <i data-lucide="arrow-right" class="size-4"></i>
            </button>

            <button
                x-cloak
                x-show="step === 4"
                type="submit"
                :disabled="!confirmed || submitting"
                :class="!confirmed || submitting ? 'cursor-not-allowed opacity-50' : ''"
                class="inline-flex min-h-13 items-center justify-center gap-2 rounded-2xl bg-gradient-to-r from-brand-600 to-fuchsia-600 px-7 text-sm font-extrabold text-white shadow-lg"
            >
                <template x-if="!submitting">
                    <span class="inline-flex items-center gap-2">
                        Submit Application
                        <i data-lucide="send" class="size-4"></i>
                    </span>
                </template>

                <template x-if="submitting">
                    <span class="inline-flex items-center gap-2">
                        <span class="size-4 animate-spin rounded-full border-2 border-white/30 border-t-white"></span>
                        Submitting...
                    </span>
                </template>
            </button>
        </div>
    </form>
</div>
@endsection
