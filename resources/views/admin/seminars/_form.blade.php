@php
    $editing = $seminar->exists;
@endphp

<div class="grid gap-7">
    <section class="overflow-hidden rounded-3xl bg-gradient-to-br from-navy-950 via-navy-800 to-brand-800 text-white shadow-sm">
        <div class="flex flex-wrap items-start justify-between gap-5 p-6 sm:p-8">
            <div class="max-w-2xl"><span class="text-xs font-bold uppercase tracking-widest text-cyan-200">Seminar setup</span><h2 class="mt-2 font-display text-2xl font-extrabold sm:text-3xl">{{ $editing ? 'Update your seminar' : 'Create a learning opportunity' }}</h2><p class="mt-3 text-sm leading-6 text-slate-300">Set the topic, introduce your speakers, and organize the schedule and registration in one place.</p></div>
            <span class="rounded-full border border-white/20 bg-white/10 px-4 py-2 text-xs font-bold">{{ $editing ? ucfirst($seminar->status) : 'New seminar' }}</span>
        </div>
        <nav aria-label="Seminar form sections" class="flex flex-wrap gap-2 border-t border-white/10 px-6 py-4 sm:px-8">
            @foreach(['overview' => 'Overview', 'speakers' => 'Speakers', 'schedule' => 'Schedule', 'registration' => 'Registration'] as $anchor => $label)
                <a href="#seminar-{{ $anchor }}" class="rounded-xl bg-white/10 px-4 py-2 text-xs font-bold text-white hover:bg-white/20">{{ $label }}</a>
            @endforeach
        </nav>
    </section>
    <section id="seminar-overview" class="scroll-mt-24 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
        <div class="flex items-center gap-3">
            <span aria-hidden="true" class="grid size-11 shrink-0 place-items-center rounded-2xl bg-brand-50 text-brand-600"><i data-lucide="book-open" class="size-5"></i></span>
            <div><h2 class="font-display text-xl font-extrabold">Seminar Overview</h2><p class="mt-1 text-sm text-slate-500">Give applicants a clear idea of what they will learn.</p></div>
        </div>

        <div class="mt-6 grid gap-5 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <label class="mb-2 block text-sm font-bold">Seminar Title</label>
                <input
                    name="title"
                    value="{{ old('title', $seminar->title) }}"
                    required
                    class="min-h-13 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm"
                >
            </div>

            <div class="sm:col-span-2">
                <label class="mb-2 block text-sm font-bold">Short Description</label>
                <textarea
                    name="short_description"
                    rows="3"
                    class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm"
                >{{ old('short_description', $seminar->short_description) }}</textarea>
            </div>

            <div class="sm:col-span-2">
                <label class="mb-2 block text-sm font-bold">Full Description</label>
                <textarea
                    name="description"
                    rows="8"
                    required
                    class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm"
                >{{ old('description', $seminar->description) }}</textarea>
            </div>

            <div>
                <label class="mb-2 block text-sm font-bold">Learning Outcomes</label>
                <textarea
                    name="learning_outcomes"
                    rows="6"
                    placeholder="One outcome per line"
                    class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm"
                >{{ old('learning_outcomes', $seminar->learning_outcomes) }}</textarea>
            </div>

            <div>
                <label class="mb-2 block text-sm font-bold">Requirements</label>
                <textarea
                    name="requirements"
                    rows="6"
                    placeholder="One requirement per line"
                    class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm"
                >{{ old('requirements', $seminar->requirements) }}</textarea>
            </div>
        </div>
    </section>

    @include('admin.seminars._speakers')

    <section id="seminar-schedule" class="scroll-mt-24 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
        <div class="flex items-center gap-3">
            <span aria-hidden="true" class="grid size-11 shrink-0 place-items-center rounded-2xl bg-brand-50 text-brand-600"><i data-lucide="calendar-clock" class="size-5"></i></span>
            <div><h2 class="font-display text-xl font-extrabold">Schedule & Access</h2><p class="mt-1 text-sm text-slate-500">Choose the date, time, and how participants will join.</p></div>
        </div>

        <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            <div>
                <label class="mb-2 block text-sm font-bold">Seminar Date</label>
                <input
                    type="date"
                    name="seminar_date"
                    value="{{ old('seminar_date', $seminar->seminar_date?->format('Y-m-d')) }}"
                    required
                    class="min-h-13 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm"
                >
            </div>

            <div>
                <label class="mb-2 block text-sm font-bold">Start Time</label>
                <input
                    type="time"
                    name="start_time"
                    value="{{ old('start_time', $seminar->start_time ? substr($seminar->start_time, 0, 5) : '') }}"
                    required
                    class="min-h-13 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm"
                >
            </div>

            <div>
                <label class="mb-2 block text-sm font-bold">End Time</label>
                <input
                    type="time"
                    name="end_time"
                    value="{{ old('end_time', $seminar->end_time ? substr($seminar->end_time, 0, 5) : '') }}"
                    required
                    class="min-h-13 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm"
                >
            </div>

            <div>
                <label class="mb-2 block text-sm font-bold">Timezone</label>
                <input
                    name="timezone"
                    value="{{ old('timezone', $seminar->timezone ?: 'Asia/Manila') }}"
                    required
                    class="min-h-13 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm"
                >
            </div>

            <div>
                <label class="mb-2 block text-sm font-bold">Platform</label>
                <input
                    name="platform"
                    value="{{ old('platform', $seminar->platform ?: 'Zoom') }}"
                    required
                    class="min-h-13 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm"
                >
            </div>

            <div>
                <label class="mb-2 block text-sm font-bold">Meeting Link</label>
                <input
                    type="url"
                    name="meeting_link"
                    value="{{ old('meeting_link', $seminar->meeting_link) }}"
                    class="min-h-13 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm"
                >
            </div>

            <div>
                <label class="mb-2 block text-sm font-bold">Meeting ID</label>
                <input
                    name="meeting_id"
                    value="{{ old('meeting_id', $seminar->meeting_id) }}"
                    class="min-h-13 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm"
                >
            </div>

            <div>
                <label class="mb-2 block text-sm font-bold">Meeting Password</label>
                <input
                    name="meeting_password"
                    value="{{ old('meeting_password', $seminar->meeting_password) }}"
                    class="min-h-13 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm"
                >
            </div>

            <div>
                <label class="mb-2 block text-sm font-bold">Registration Deadline</label>
                <input
                    type="datetime-local"
                    name="registration_deadline"
                    value="{{ old('registration_deadline', $seminar->registration_deadline?->format('Y-m-d\TH:i')) }}"
                    class="min-h-13 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm"
                >
            </div>
        </div>
    </section>

    <section
        id="seminar-registration"
        x-data="{ free: {{ old('is_free', $seminar->exists ? $seminar->is_free : true) ? 'true' : 'false' }} }"
        class="scroll-mt-24 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8"
    >
        <div class="flex items-center gap-3">
            <span aria-hidden="true" class="grid size-11 shrink-0 place-items-center rounded-2xl bg-brand-50 text-brand-600"><i data-lucide="clipboard-check" class="size-5"></i></span>
            <div><h2 class="font-display text-xl font-extrabold">Registration & Publishing</h2><p class="mt-1 text-sm text-slate-500">Set availability and review the details before publishing.</p></div>
        </div>

        <div class="mt-6 grid gap-5 sm:grid-cols-2">
            <div>
                <label class="mb-2 block text-sm font-bold">Capacity</label>
                <input
                    type="number"
                    min="1"
                    name="capacity"
                    value="{{ old('capacity', $seminar->capacity) }}"
                    placeholder="Leave empty for unlimited"
                    class="min-h-13 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm"
                >
            </div>

            <div>
                <label class="mb-2 block text-sm font-bold">Status</label>
                <select
                    name="status"
                    class="min-h-13 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm"
                >
                    @foreach (['draft', 'published', 'completed', 'cancelled'] as $status)
                        <option
                            value="{{ $status }}"
                            @selected(old('status', $seminar->status ?: 'draft') === $status)
                        >
                            {{ ucfirst($status) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <label class="flex items-center justify-between rounded-2xl border border-slate-200 p-4">
                <span>
                    <strong class="block text-sm">Free Seminar</strong>
                    <small class="text-slate-500">Applicants can register without payment.</small>
                </span>

                <input
                    type="checkbox"
                    name="is_free"
                    value="1"
                    x-model="free"
                    class="size-5 rounded text-brand-600"
                >
            </label>

            <div x-show="!free">
                <label class="mb-2 block text-sm font-bold">Registration Fee</label>
                <input
                    type="number"
                    step="0.01"
                    min="0"
                    name="registration_fee"
                    value="{{ old('registration_fee', $seminar->registration_fee) }}"
                    class="min-h-13 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm"
                >
            </div>

            <label class="flex items-center justify-between rounded-2xl border border-slate-200 p-4">
                <span>
                    <strong class="block text-sm">Featured Seminar</strong>
                    <small class="text-slate-500">Prioritize this seminar in listings.</small>
                </span>

                <input
                    type="checkbox"
                    name="is_featured"
                    value="1"
                    @checked(old('is_featured', $seminar->is_featured))
                    class="size-5 rounded text-brand-600"
                >
            </label>

            <div>
                <label class="mb-2 block text-sm font-bold">Cover Image</label>
                @if($seminar->cover_image)<img src="{{ asset('storage/'.$seminar->cover_image) }}" alt="Current seminar cover" class="mb-3 h-28 w-full rounded-xl object-cover">@endif
                <input
                    type="file"
                    name="cover_image"
                    accept="image/*"
                    class="block w-full rounded-2xl border border-slate-200 bg-slate-50 p-3 text-sm"
                >
            </div>
        </div>
    </section>
</div>
