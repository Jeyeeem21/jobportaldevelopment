@php
    $selectedSkills = collect(old('skills', $job->exists ? $job->skills->pluck('id')->all() : []))
        ->map(fn ($id) => (string) $id)
        ->all();
@endphp

<div class="grid gap-7 xl:grid-cols-[minmax(0,1fr)_340px]">
    <div class="space-y-7">
        <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <h2 class="font-display text-2xl font-extrabold">Basic Information</h2>

            <div class="mt-7 grid gap-5 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label class="mb-2 block text-sm font-bold">Job Title</label>
                    <input name="title" value="{{ old('title', $job->title) }}" required class="min-h-13 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm outline-none focus:border-brand-500 focus:ring-4 focus:ring-brand-100">
                </div>

                <div class="sm:col-span-2">
                    <div class="mb-2 flex flex-wrap items-center justify-between gap-3">
                        <label for="company_id" class="block text-sm font-bold">
                            Company
                        </label>

                        <button
                            type="button"
                            id="open-company-modal"
                            onclick="openCompanyModal()"
                            class="cursor-pointer inline-flex items-center gap-2 rounded-xl bg-emerald-50 px-3 py-2 text-xs font-extrabold text-emerald-700 hover:bg-emerald-100"
                        >
                            <i data-lucide="plus" class="size-4"></i>
                            Add New Company
                        </button>
                    </div>

                    <select
                        id="company_id"
                        name="company_id"
                        required
                        class="min-h-13 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm outline-none focus:border-brand-500 focus:ring-4 focus:ring-brand-100"
                    >
                        <option value="">Select company</option>

                        @foreach ($companies as $company)
                            <option
                                value="{{ $company->id }}"
                                @selected((string) old('company_id') === (string) $company->id)
                            >
                                {{ $company->name }}
                            </option>
                        @endforeach
                    </select>

                    <p class="mt-2 text-xs text-slate-500">
                        Select an existing company or add a new one without leaving this job form.
                    </p>

                    @error('company_id')
                        <p class="mt-2 text-xs font-semibold text-rose-600">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div>
                    <label class="mb-2 block text-sm font-bold">Category</label>
                    <select name="category_id" required class="min-h-13 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm">
                        <option value="">Select category</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected((string) old('category_id', $job->category_id) === (string) $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-bold">Job Type</label>
                    <select name="job_type_id" required class="min-h-13 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm">
                        <option value="">Select job type</option>
                        @foreach ($jobTypes as $type)
                            <option value="{{ $type->id }}" @selected((string) old('job_type_id', $job->job_type_id) === (string) $type->id)>{{ $type->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-bold">Work Setup</label>
                    <select name="work_setup_id" required class="min-h-13 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm">
                        <option value="">Select setup</option>
                        @foreach ($workSetups as $setup)
                            <option value="{{ $setup->id }}" @selected((string) old('work_setup_id', $job->work_setup_id) === (string) $setup->id)>{{ $setup->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="job_location" class="block text-sm font-semibold text-gray-700 mb-2">
                        Job Location
                    </label>

                    <input
                        type="text"
                        name="location"
                        id="job_location"
                        required
                        maxlength="255"
                        value="{{ old('location', $job->location ?? '') }}"
                        placeholder="e.g. Pinamalayan"
                        class="min-h-13 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm outline-none focus:border-brand-500 focus:ring-4 focus:ring-brand-100"
                    >
                </div>

                <div>
                    <label class="mb-2 block text-sm font-bold">Experience Level</label>
                    <select name="experience_level_id" class="min-h-13 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm">
                        <option value="">Not specified</option>
                        @foreach ($experienceLevels as $level)
                            <option value="{{ $level->id }}" @selected((string) old('experience_level_id', $job->experience_level_id) === (string) $level->id)>{{ $level->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-bold">Education Level</label>
                    <select name="education_level_id" class="min-h-13 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm">
                        <option value="">Not specified</option>
                        @foreach ($educationLevels as $level)
                            <option value="{{ $level->id }}" @selected((string) old('education_level_id', $job->education_level_id) === (string) $level->id)>{{ $level->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-bold">Slots Available</label>
                    <input name="number_of_positions" type="number" min="1" value="{{ old('number_of_positions', $job->number_of_positions ?: 1) }}" required class="min-h-13 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm">
                </div>
            </div>
        </section>


        <section
            x-data="{ requirement: @js(old('seminar_requirement', $job->seminar_requirement ?? 'none')) }"
            class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8"
        >
            <div class="flex items-start gap-4">
                <span class="grid size-12 shrink-0 place-items-center rounded-2xl bg-violet-50 text-violet-700">
                    <i data-lucide="presentation" class="size-5"></i>
                </span>
                <div>
                    <h2 class="font-display text-2xl font-extrabold">Seminar Requirement</h2>
                    <p class="mt-1 max-w-2xl text-sm leading-6 text-slate-500">
                        Choose whether a seminar is required, optional, or not needed for this job.
                        Seminars may be face-to-face or online.
                    </p>
                </div>
            </div>

            <div class="mt-6 grid gap-5 sm:grid-cols-2">
                <div>
                    <label class="mb-2 block text-sm font-bold">Requirement</label>
                    <select
                        name="seminar_requirement"
                        x-model="requirement"
                        required
                        class="min-h-13 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm"
                    >
                        <option value="none">No Seminar Required</option>
                        <option value="optional">Optional Seminar</option>
                        <option value="required">Required Seminar</option>
                    </select>
                    @error('seminar_requirement')
                        <p class="mt-2 text-xs font-semibold text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div x-show="requirement !== 'none'" x-cloak>
                    <label class="mb-2 block text-sm font-bold">Select Seminar</label>
                    <select
                        name="seminar_id"
                        :required="requirement !== 'none'"
                        class="min-h-13 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm"
                    >
                        <option value="">Select seminar</option>
                        @foreach ($seminars as $seminar)
                            <option
                                value="{{ $seminar->id }}"
                                @selected((string) old('seminar_id', $job->seminar_id) === (string) $seminar->id)
                            >
                                {{ $seminar->title }}
                                — {{ $seminar->seminar_date?->format('M d, Y') }}
                                @if($seminar->platform) — {{ $seminar->platform }} @endif
                            </option>
                        @endforeach
                    </select>
                    @error('seminar_id')
                        <p class="mt-2 text-xs font-semibold text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div
                x-show="requirement === 'required'"
                x-cloak
                class="mt-5 flex items-start gap-3 rounded-2xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800"
            >
                <i data-lucide="shield-alert" class="mt-0.5 size-4 shrink-0"></i>
                <span>Applicants must have attended the selected seminar before they can apply for this job.</span>
            </div>

            <div
                x-show="requirement === 'optional'"
                x-cloak
                class="mt-5 flex items-start gap-3 rounded-2xl border border-blue-100 bg-blue-50 p-4 text-sm text-blue-700"
            >
                <i data-lucide="info" class="mt-0.5 size-4 shrink-0"></i>
                <span>The selected seminar will be recommended to applicants, but it will not be mandatory.</span>
            </div>
        </section>

        <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <h2 class="font-display text-2xl font-extrabold">Job Content</h2>

            <div class="mt-7 space-y-5">
                @foreach ([
                    ['description', 'Job Description', true],
                    ['benefits', 'Benefits', false],
                ] as $field)
                    <div>
                        <label class="mb-2 block text-sm font-bold">{{ $field[1] }}</label>
                        <textarea name="{{ $field[0] }}" rows="{{ $field[0] === 'description' ? 8 : 6 }}" @required($field[2]) class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-brand-500 focus:ring-4 focus:ring-brand-100">{{ old($field[0], $job->{$field[0]}) }}</textarea>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                <div class="flex items-start gap-4">
                    <span class="grid size-12 shrink-0 place-items-center rounded-2xl bg-emerald-50 text-emerald-700">
                        <i data-lucide="sparkles" class="size-5"></i>
                    </span>

                    <div>
                        <h2 class="font-display text-2xl font-extrabold">Job Skills</h2>
                        <p class="mt-1 max-w-2xl text-sm leading-6 text-slate-500">
                            Search and select one or more skills relevant to this job post.
                        </p>
                    </div>
                </div>

                <span
                    id="job-skills-count"
                    class="inline-flex w-fit items-center gap-2 rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-bold text-emerald-700"
                >
                    <i data-lucide="badge-check" class="size-3.5"></i>
                    0 Selected
                </span>
            </div>

            <div class="mt-6">
                <label for="job_skills" class="mb-2 block text-sm font-bold text-slate-700">
                    Skills
                </label>

                <p class="mb-3 text-xs leading-5 text-slate-500">
                    Type a skill name to search, then select as many skills as needed.
                </p>

                <select
                    id="job_skills"
                    name="skills[]"
                    multiple
                    class="w-full"
                    data-placeholder="Select one or more skills"
                >
                    @foreach ($skills as $skill)
                        <option
                            value="{{ $skill->id }}"
                            data-name="{{ $skill->name }}"
                            @selected(in_array((string) $skill->id, $selectedSkills, true))
                        >
                            {{ $skill->name }}
                        </option>
                    @endforeach
                </select>

                @error('skills')
                    <p class="mt-2 text-xs font-semibold text-rose-600">{{ $message }}</p>
                @enderror

                @error('skills.*')
                    <p class="mt-2 text-xs font-semibold text-rose-600">{{ $message }}</p>
                @enderror

                <div class="mt-4 flex items-start gap-2 rounded-2xl border border-blue-100 bg-blue-50 p-4 text-xs leading-5 text-blue-700">
                    <i data-lucide="info" class="mt-0.5 size-4 shrink-0"></i>
                    <span>
                        All selected skills will be attached to this job and used for applicant skill matching and job recommendations.
                    </span>
                </div>

                {{-- SELECTED SKILLS PREVIEW --}}
                <div class="mt-5 overflow-hidden rounded-2xl border border-slate-200">
                    <div class="flex items-center justify-between border-b border-slate-100 bg-slate-50/80 px-4 py-3">
                        <div class="flex items-center gap-2">
                            <i data-lucide="list-checks" class="size-4 text-emerald-600"></i>
                            <span class="text-xs font-extrabold uppercase tracking-wider text-slate-600">
                                Selected Job Skills
                            </span>
                        </div>
                    </div>

                    <div
                        id="job-skills-preview-list"
                        class="grid gap-3 p-4 sm:grid-cols-2 xl:grid-cols-3"
                    >
                        {{-- populated by JavaScript --}}
                    </div>

                    <div id="job-skills-empty-preview" class="px-5 py-8 text-center">
                        <span class="mx-auto grid size-12 place-items-center rounded-2xl bg-slate-100 text-slate-400">
                            <i data-lucide="search" class="size-5"></i>
                        </span>

                        <p class="mt-3 text-sm font-extrabold text-slate-700">
                            No skills selected
                        </p>

                        <p class="mt-1 text-xs text-slate-400">
                            Search and select skills above to add them to this job post.
                        </p>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <aside>
        <div class="sticky top-28 space-y-5">
            <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="font-display text-xl font-extrabold">Salary</h2>

                <div class="mt-5 space-y-4">
                    <div class="grid grid-cols-2 gap-3">
                        <input name="salary_min" type="number" min="0" step="0.01" value="{{ old('salary_min', $job->salary_min) }}" placeholder="Minimum" class="min-h-12 rounded-xl border border-slate-200 bg-slate-50 px-3 text-sm">
                        <input name="salary_max" type="number" min="0" step="0.01" value="{{ old('salary_max', $job->salary_max) }}" placeholder="Maximum" class="min-h-12 rounded-xl border border-slate-200 bg-slate-50 px-3 text-sm">
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <input name="salary_currency" value="{{ old('salary_currency', $job->salary_currency ?: ($siteSettings['currency'] ?? 'PHP')) }}" maxlength="3" required class="min-h-12 rounded-xl border border-slate-200 bg-slate-50 px-3 text-sm uppercase">
                        <select name="salary_period" required class="min-h-12 rounded-xl border border-slate-200 bg-slate-50 px-3 text-sm">
                            @foreach (['hourly', 'daily', 'weekly', 'monthly', 'yearly'] as $period)
                                <option value="{{ $period }}" @selected(old('salary_period', $job->salary_period ?: 'monthly') === $period)>{{ ucfirst($period) }}</option>
                            @endforeach
                        </select>
                    </div>

                    <label class="flex items-center gap-3 text-sm">
                        <input type="checkbox" name="show_salary" value="1" @checked(old('show_salary', $job->exists ? $job->show_salary : true)) class="size-4 rounded text-brand-600">
                        Show salary publicly
                    </label>
                </div>
            </section>

            <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="font-display text-xl font-extrabold">Publishing</h2>

                <div class="mt-5 space-y-4">
                    <div>
                        <label class="mb-2 block text-sm font-bold">Status</label>
                        <select name="status" required class="min-h-12 w-full rounded-xl border border-slate-200 bg-slate-50 px-3 text-sm">
                            @foreach (['draft', 'published', 'closed', 'archived'] as $status)
                                <option value="{{ $status }}" @selected(old('status', $job->status ?: 'draft') === $status)>{{ ucfirst($status) }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-bold">Application Deadline</label>
                        <input name="application_deadline" type="date" value="{{ old('application_deadline', $job->application_deadline?->format('Y-m-d')) }}" class="min-h-12 w-full rounded-xl border border-slate-200 bg-slate-50 px-3 text-sm">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-bold">Target Start Date</label>
                        <input name="start_date" type="date" value="{{ old('start_date', $job->start_date?->format('Y-m-d')) }}" class="min-h-12 w-full rounded-xl border border-slate-200 bg-slate-50 px-3 text-sm">
                    </div>

                    @foreach ([
                        ['is_urgent', 'Urgent Hiring'],
                        ['is_featured', 'Featured Job'],
                        ['is_confidential', 'Confidential Company'],
                    ] as $option)
                        <label class="flex items-center gap-3 text-sm">
                            <input type="checkbox" name="{{ $option[0] }}" value="1" @checked(old($option[0], $job->{$option[0]})) class="size-4 rounded text-brand-600">
                            {{ $option[1] }}
                        </label>
                    @endforeach

                    @if ($job->exists && $job->approval_status === 'rejected')
                        <label class="flex items-center gap-3 rounded-xl bg-amber-50 p-3 text-sm text-amber-800">
                            <input type="checkbox" name="resubmit_for_approval" value="1" class="size-4 rounded text-brand-600">
                            Resubmit for approval
                        </label>
                    @endif
                </div>
            </section>

            <button type="submit" class="flex min-h-14 w-full items-center justify-center gap-2 rounded-2xl bg-gradient-to-r from-brand-600 to-fuchsia-600 px-6 text-sm font-extrabold text-white shadow-xl">
                <i data-lucide="save" class="size-5"></i>
                Create Job Listing
            </button>
        </div>
    </aside>
</div>
<script>
    function openCompanyModal() {
        const modal = document.getElementById('company-modal');

        if (!modal) {
            console.error('Company modal not found.');
            return;
        }

        modal.classList.remove('hidden');
        modal.classList.add('flex');
        modal.setAttribute('aria-hidden', 'false');

        document.body.classList.add('overflow-hidden');

        setTimeout(() => {
            document.getElementById('quick_company_name')?.focus();
        }, 100);
    }

    function closeCompanyModal() {
        const modal = document.getElementById('company-modal');

        if (!modal) {
            return;
        }

        modal.classList.add('hidden');
        modal.classList.remove('flex');
        modal.setAttribute('aria-hidden', 'true');

        document.body.classList.remove('overflow-hidden');
    }
</script>

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/choices.js/public/assets/styles/choices.min.css">
<style>
    /* Job Skills - Choices.js multiple select */
    .job-skills-choices {
        margin-bottom: 0 !important;
    }

    .job-skills-choices .choices__inner {
        min-height: 52px !important;
        display: flex !important;
        align-items: center !important;
        flex-wrap: wrap !important;
        gap: 4px !important;

        border: 1px solid #e2e8f0 !important;
        border-radius: 1rem !important;
        background: #f8fafc !important;

        padding: 7px 12px !important;
        font-size: .875rem !important;
    }

    .job-skills-choices.is-focused .choices__inner,
    .job-skills-choices.is-open .choices__inner {
        border-color: #8b5cf6 !important;
        box-shadow: 0 0 0 4px rgba(139, 92, 246, .10) !important;
    }

    .job-skills-choices .choices__list--multiple {
        display: flex !important;
        align-items: center !important;
        flex-wrap: wrap !important;
        gap: 6px !important;
    }

    .job-skills-choices .choices__list--multiple .choices__item {
        display: inline-flex !important;
        align-items: center !important;

        margin: 0 !important;
        border: 0 !important;
        border-radius: 9999px !important;

        background: #ede9fe !important;
        padding: 6px 10px !important;

        color: #6d28d9 !important;
        font-size: .75rem !important;
        font-weight: 700 !important;
    }

    .job-skills-choices .choices__list--multiple .choices__button {
        margin-left: 7px !important;
        border-left: 0 !important;
        filter: none !important;
        opacity: .65 !important;
    }

    .job-skills-choices .choices__input {
        min-width: 150px !important;
        margin: 0 !important;
        padding: 7px 4px !important;

        border: 0 !important;
        background: transparent !important;

        box-shadow: none !important;
        outline: none !important;

        font-size: .875rem !important;
    }

    .job-skills-choices .choices__list--dropdown,
    .job-skills-choices .choices__list[aria-expanded] {
        margin-top: 6px !important;

        overflow: hidden;
        border: 1px solid #e2e8f0 !important;
        border-radius: 1rem !important;

        background: #fff !important;
        box-shadow: 0 15px 35px rgba(15, 23, 42, .12) !important;
    }

    .job-skills-choices .choices__list--dropdown .choices__input,
    .job-skills-choices .choices__list[aria-expanded] .choices__input {
        width: calc(100% - 24px) !important;
        min-width: 0 !important;

        margin: 12px !important;
        padding: 10px 12px !important;

        border: 1px solid #e2e8f0 !important;
        border-radius: .75rem !important;

        background: #f8fafc !important;
    }

    .job-skills-choices .choices__list--dropdown .choices__item,
    .job-skills-choices .choices__list[aria-expanded] .choices__item {
        padding: 11px 16px !important;
        font-size: .875rem !important;
    }

    .job-skills-choices .choices__list--dropdown .choices__item--selectable.is-highlighted,
    .job-skills-choices .choices__list[aria-expanded] .choices__item--selectable.is-highlighted {
        background: #f8fafc !important;
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const select = document.getElementById('job_skills');
    const previewList = document.getElementById('job-skills-preview-list');
    const emptyPreview = document.getElementById('job-skills-empty-preview');
    const countLabel = document.getElementById('job-skills-count');

    if (!select || !previewList || !emptyPreview || !countLabel) {
        return;
    }

    function escapeHtml(value) {
        return String(value ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function updateSkillPreview() {
        const selected = Array.from(select.selectedOptions)
            .filter(option => option.value);

        countLabel.innerHTML = `
            <i data-lucide="badge-check" class="size-3.5"></i>
            ${selected.length} Selected
        `;

        previewList.innerHTML = '';

        emptyPreview.classList.toggle('hidden', selected.length > 0);
        previewList.classList.toggle('hidden', selected.length === 0);

        selected.forEach(function (option) {
            const skillName = option.dataset.name || option.textContent.trim();

            const item = document.createElement('div');
            item.className = 'rounded-2xl border border-slate-200 bg-white p-4 shadow-sm';

            item.innerHTML = `
                <div class="flex items-start gap-3">
                    <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-emerald-50 text-emerald-700">
                        <i data-lucide="badge-check" class="size-4"></i>
                    </span>

                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-extrabold text-slate-900">
                            ${escapeHtml(skillName)}
                        </p>

                        <p class="mt-1 text-[11px] text-slate-400">
                            Selected Skill
                        </p>
                    </div>
                </div>
            `;

            previewList.appendChild(item);
        });

        if (window.lucide) {
            window.lucide.createIcons();
        }
    }

    function initializeChoices() {
        if (typeof Choices === 'undefined' || select.dataset.choicesInitialized === '1') {
            return;
        }

        const choices = new Choices(select, {
            removeItemButton: true,
            searchEnabled: true,
            searchChoices: true,
            shouldSort: true,
            shouldSortItems: false,
            placeholder: true,
            placeholderValue: 'Select one or more skills...',
            searchPlaceholderValue: 'Search skills...',
            noResultsText: 'No matching skills found',
            noChoicesText: 'No more skills available',
            itemSelectText: '',
            allowHTML: false,
            duplicateItemsAllowed: false,
            searchResultLimit: 100,
            renderChoiceLimit: -1,
        });

        select.dataset.choicesInitialized = '1';

        if (choices.containerOuter?.element) {
            choices.containerOuter.element.classList.add('job-skills-choices');
        }
    }

    if (typeof Choices !== 'undefined') {
        initializeChoices();
    } else {
        const existingScript = document.querySelector('script[data-job-choices-js]');

        if (existingScript) {
            existingScript.addEventListener('load', initializeChoices, { once: true });
        } else {
            const script = document.createElement('script');
            script.src = 'https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js';
            script.dataset.jobChoicesJs = '1';
            script.onload = initializeChoices;
            document.head.appendChild(script);
        }
    }

    select.addEventListener('change', updateSkillPreview);
    select.addEventListener('addItem', updateSkillPreview);
    select.addEventListener('removeItem', updateSkillPreview);

    updateSkillPreview();
});
</script>
@endpush
