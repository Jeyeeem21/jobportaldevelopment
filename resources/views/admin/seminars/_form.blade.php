@php
    $editing = $seminar->exists;
@endphp

<div class="grid gap-7">
    <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
        <h2 class="font-display text-2xl font-extrabold">Seminar Information</h2>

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

            <div>
                <label class="mb-2 block text-sm font-bold">Speaker Name</label>
                <input
                    name="speaker_name"
                    value="{{ old('speaker_name', $seminar->speaker_name) }}"
                    required
                    class="min-h-13 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm"
                >
            </div>

            <div>
                <label class="mb-2 block text-sm font-bold">Speaker Position</label>
                <input
                    name="speaker_title"
                    value="{{ old('speaker_title', $seminar->speaker_title) }}"
                    class="min-h-13 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm"
                >
            </div>

            <div>
                <label class="mb-2 block text-sm font-bold">Speaker Company</label>
                <input
                    name="speaker_company"
                    value="{{ old('speaker_company', $seminar->speaker_company) }}"
                    class="min-h-13 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm"
                >
            </div>

            <div>
                <label class="mb-2 block text-sm font-bold">Speaker Photo</label>
                <input
                    type="file"
                    name="speaker_photo"
                    accept="image/*"
                    class="block w-full rounded-2xl border border-slate-200 bg-slate-50 p-3 text-sm"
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

    <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
        <h2 class="font-display text-2xl font-extrabold">Schedule & Access</h2>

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
                    value="{{ old('start_time', $seminar->start_time) }}"
                    required
                    class="min-h-13 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm"
                >
            </div>

            <div>
                <label class="mb-2 block text-sm font-bold">End Time</label>
                <input
                    type="time"
                    name="end_time"
                    value="{{ old('end_time', $seminar->end_time) }}"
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
        x-data="{ free: {{ old('is_free', $seminar->exists ? $seminar->is_free : true) ? 'true' : 'false' }} }"
        class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8"
    >
        <h2 class="font-display text-2xl font-extrabold">Registration Settings</h2>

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
