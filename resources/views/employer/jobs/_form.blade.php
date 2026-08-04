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
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Job Location
                    </label>

                    <input
                        type="text"
                        name="location"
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
                    <label class="mb-2 block text-sm font-bold">Number of Positions</label>
                    <input name="number_of_positions" type="number" min="1" value="{{ old('number_of_positions', $job->number_of_positions ?: 1) }}" required class="min-h-13 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm">
                </div>
            </div>
        </section>

        <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <h2 class="font-display text-2xl font-extrabold">Job Content</h2>

            <div class="mt-7 space-y-5">
                @foreach ([
                    ['description', 'Job Description', true],
                    ['responsibilities', 'Responsibilities', false],
                    ['qualifications', 'Qualifications', false],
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
            <h2 class="font-display text-2xl font-extrabold">Skills</h2>

            <div class="mt-6 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($skills as $skill)
                    <label class="flex cursor-pointer items-center gap-3 rounded-2xl border border-slate-200 p-4 hover:border-brand-300 hover:bg-brand-50">
                        <input type="checkbox" name="skills[]" value="{{ $skill->id }}" @checked(in_array((string) $skill->id, $selectedSkills, true)) class="size-4 rounded border-slate-300 text-brand-600">
                        <span class="text-sm font-semibold">{{ $skill->name }}</span>
                    </label>
                @endforeach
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
                        <input name="salary_currency" value="{{ old('salary_currency', $job->salary_currency ?: 'PHP') }}" maxlength="3" required class="min-h-12 rounded-xl border border-slate-200 bg-slate-50 px-3 text-sm uppercase">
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
                {{ $job->exists ? 'Update Job Post' : 'Create Job Post' }}
            </button>
        </div>
    </aside>
</div>
