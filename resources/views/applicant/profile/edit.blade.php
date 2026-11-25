@extends('layouts.applicant')

@section('title', 'My Profile')
@section('page_title', 'My Profile')

@section('content')
<form
    action="{{ route('applicant.profile.update') }}"
    method="POST"
    enctype="multipart/form-data"
    class="grid gap-7 xl:grid-cols-[minmax(0,1fr)_340px]"
    x-data="{
        preview: '{{ $user->avatar ? asset('storage/'.$user->avatar) : '' }}',
        initials: '{{ strtoupper(substr($user->first_name, 0, 1).substr($user->last_name, 0, 1)) }}',
        removed: false,
        selectImage(event) {
            const file = event.target.files[0];

            if (!file) {
                return;
            }

            this.preview = URL.createObjectURL(file);
            this.removed = false;
        },
        removeImage() {
            this.preview = '';
            this.removed = true;
            this.$refs.avatarInput.value = '';
        }
    }"
>
    @csrf
    @method('PUT')

    <input type="hidden" name="remove_avatar" :value="removed ? 1 : 0">

    <div class="space-y-7">
        <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <div>
                <h2 class="font-display text-2xl font-extrabold">Profile Picture</h2>
                <p class="mt-2 text-sm text-slate-500">
                    Upload a clear square photo. JPG, PNG, or WEBP up to 3 MB.
                </p>
            </div>

            <div class="mt-7 flex flex-col gap-6 sm:flex-row sm:items-center">
                <div class="relative shrink-0">
                    <div class="grid size-32 place-items-center overflow-hidden rounded-[2rem] border-4 border-white bg-gradient-to-br from-brand-100 to-fuchsia-100 shadow-xl">
                        <template x-if="preview">
                            <img
                                :src="preview"
                                alt="Profile picture preview"
                                class="h-full w-full object-cover"
                            >
                        </template>

                        <template x-if="!preview">
                            <span class="font-display text-3xl font-extrabold text-brand-700" x-text="initials"></span>
                        </template>
                    </div>

                    <span class="absolute -bottom-2 -right-2 grid size-10 place-items-center rounded-xl border-4 border-white bg-brand-600 text-white shadow-lg">
                        <i data-lucide="camera" class="size-4"></i>
                    </span>
                </div>

                <div class="flex-1">
                    <input
                        x-ref="avatarInput"
                        id="avatar"
                        name="avatar"
                        type="file"
                        accept="image/jpeg,image/png,image/webp"
                        @change="selectImage($event)"
                        class="hidden"
                    >

                    <div class="flex flex-wrap gap-3">
                        <label
                            for="avatar"
                            class="inline-flex min-h-12 cursor-pointer items-center gap-2 rounded-xl bg-gradient-to-r from-brand-600 to-fuchsia-600 px-5 text-sm font-extrabold text-white shadow-lg"
                        >
                            <i data-lucide="upload" class="size-4"></i>
                            Choose Photo
                        </label>

                        <button
                            type="button"
                            @click="removeImage()"
                            class="inline-flex min-h-12 items-center gap-2 rounded-xl border border-rose-200 bg-rose-50 px-5 text-sm font-bold text-rose-600 hover:bg-rose-100"
                        >
                            <i data-lucide="trash-2" class="size-4"></i>
                            Remove
                        </button>
                    </div>

                    <p class="mt-3 text-xs leading-5 text-slate-400">
                        Minimum size: 200×200 pixels. Recommended: a centered headshot with a clean background.
                    </p>
                </div>
            </div>
        </section>

        <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <div>
                <h2 class="font-display text-2xl font-extrabold">Personal Information</h2>
                <p class="mt-2 text-sm text-slate-500">Update your basic account and contact information.</p>
            </div>

            <div class="mt-7 grid gap-5 sm:grid-cols-2">
                @foreach ([
                    ['first_name', 'First Name', $user->first_name, true],
                    ['middle_name', 'Middle Name', $user->middle_name, false],
                    ['last_name', 'Last Name', $user->last_name, true],
                    ['phone', 'Mobile Number', $user->phone, true],
                    ['email', 'Email Address', $user->email, true],
                ] as $field)
                    <div>
                        <label for="{{ $field[0] }}" class="mb-2 block text-sm font-bold text-slate-700">
                            {{ $field[1] }} @if ($field[3]) <span class="text-rose-500">*</span> @endif
                        </label>

                        <input
                            id="{{ $field[0] }}"
                            name="{{ $field[0] }}"
                            value="{{ old($field[0], $field[2]) }}"
                            @required($field[3])
                            class="min-h-13 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm outline-none focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-100"
                        >
                    </div>
                @endforeach
            </div>
        </section>

        <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <h2 class="font-display text-2xl font-extrabold">Other Information</h2>
            <div class="mt-6 grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="date_of_birth" class="mb-2 block text-sm font-bold">Date of Birth</label>
                    <input id="date_of_birth" name="date_of_birth" type="date" max="{{ today()->subDay()->toDateString() }}" value="{{ old('date_of_birth', $profile?->date_of_birth?->toDateString()) }}" data-birth-date class="min-h-12 w-full rounded-xl border border-slate-200 bg-slate-50 px-4">
                </div>
                <div>
                    <label for="age" class="mb-2 block text-sm font-bold">Age (calculated from birth date)</label>
                    <input id="age" type="text" readonly value="{{ $profile?->age }}" data-age class="min-h-12 w-full rounded-xl border border-slate-200 bg-slate-100 px-4">
                </div>
                <div>
                    <label for="gender" class="mb-2 block text-sm font-bold">Gender</label>
                    <select id="gender" name="gender" class="min-h-12 w-full rounded-xl border border-slate-200 bg-slate-50 px-4">
                        <option value="">Select gender</option>
                        @foreach(['male', 'female', 'other', 'prefer_not_to_say'] as $value)
                            <option value="{{ $value }}" @selected(old('gender', $profile?->gender) === $value)>{{ ucwords(str_replace('_', ' ', $value)) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="civil_status" class="mb-2 block text-sm font-bold">Civil Status</label>
                    <select id="civil_status" name="civil_status" class="min-h-12 w-full rounded-xl border border-slate-200 bg-slate-50 px-4">
                        <option value="">Select civil status</option>
                        @foreach(['single', 'married', 'widowed', 'separated', 'divorced', 'prefer_not_to_say'] as $value)
                            <option value="{{ $value }}" @selected(old('civil_status', $profile?->civil_status) === $value)>{{ ucwords(str_replace('_', ' ', $value)) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="nationality" class="mb-2 block text-sm font-bold">Nationality</label>
                    <input id="nationality" name="nationality" maxlength="100" value="{{ old('nationality', $profile?->nationality) }}" class="min-h-12 w-full rounded-xl border border-slate-200 bg-slate-50 px-4">
                </div>
            </div>
        </section>

        <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <h2 class="font-display text-2xl font-extrabold">About Myself</h2>
            <p class="mt-2 text-sm text-slate-500">Help employers understand your experience and career goals.</p>

            <div class="mt-7 space-y-5">
                <div>
                    <label for="headline" class="mb-2 block text-sm font-bold text-slate-700">Professional Headline <span class="text-rose-500">*</span></label>
                    <input
                        id="headline"
                        name="headline"
                        value="{{ old('headline', $profile?->headline) }}"
                        placeholder="e.g. Senior Laravel Developer"
                        required
                        class="min-h-13 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm outline-none focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-100"
                    >
                </div>

                <div>
                    <label for="professional_summary" class="mb-2 block text-sm font-bold text-slate-700">Professional Summary</label>
                    <textarea
                        id="professional_summary"
                        name="professional_summary"
                        rows="6"
                        placeholder="Describe your experience, strengths, and career goals..."
                        class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-100"
                    >{{ old('professional_summary', $profile?->professional_summary) }}</textarea>
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="years_of_experience" class="mb-2 block text-sm font-bold text-slate-700">Years of Experience</label>
                        <input
                            id="years_of_experience"
                            name="years_of_experience"
                            type="number"
                            min="0"
                            max="60"
                            value="{{ old('years_of_experience', $profile?->years_of_experience ?? 0) }}"
                            required
                            class="min-h-13 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm outline-none focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-100"
                        >
                    </div>

                    <div>
                        <label for="employment_status" class="mb-2 block text-sm font-bold text-slate-700">Employment Status</label>
                        <select id="employment_status" name="employment_status" class="min-h-13 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm outline-none focus:border-brand-500 focus:ring-4 focus:ring-brand-100">
                            <option value="">Select status</option>
                            @foreach ([
                                'employed' => 'Employed',
                                'unemployed' => 'Unemployed',
                                'self_employed' => 'Self-employed',
                                'student' => 'Student',
                                'notice_period' => 'Serving Notice Period',
                            ] as $value => $label)
                                <option value="{{ $value }}" @selected(old('employment_status', $profile?->employment_status) === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="current_salary" class="mb-2 block text-sm font-bold text-slate-700">Current Monthly Salary</label>
                        <input id="current_salary" name="current_salary" type="number" min="0" step="0.01" value="{{ old('current_salary', $profile?->current_salary) }}" class="min-h-13 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm outline-none focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-100">
                    </div>

                    <div>
                        <label for="expected_salary" class="mb-2 block text-sm font-bold text-slate-700">Expected Monthly Salary</label>
                        <input id="expected_salary" name="expected_salary" type="number" min="0" step="0.01" value="{{ old('expected_salary', $profile?->expected_salary) }}" class="min-h-13 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm outline-none focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-100">
                    </div>
                </div>
            </div>
        </section>

        <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <h2 class="font-display text-2xl font-extrabold">Location and Preferences</h2>

            <div class="mt-7 grid gap-5 sm:grid-cols-2">
                <!-- <div>
                    <label for="country_id" class="mb-2 block text-sm font-bold text-slate-700">Country</label>
                    <select id="country_id" name="country_id" class="min-h-13 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm outline-none focus:border-brand-500 focus:ring-4 focus:ring-brand-100">
                        <option value="">Select country</option>
                        @foreach ($countries as $country)
                            <option value="{{ $country->id }}" @selected((string) old('country_id', $profile?->country_id) === (string) $country->id)>{{ $country->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="city_id" class="mb-2 block text-sm font-bold text-slate-700">City</label>
                    <select id="city_id" name="city_id" class="min-h-13 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm outline-none focus:border-brand-500 focus:ring-4 focus:ring-brand-100">
                        <option value="">Select city</option>
                        @foreach ($cities as $city)
                            <option value="{{ $city->id }}" @selected((string) old('city_id', $profile?->city_id) === (string) $city->id)>
                                {{ $city->name }}{{ $city->region ? ', '.$city->region->name : '' }}
                            </option>
                        @endforeach
                    </select>
                </div> -->

                <div class="sm:col-span-2">
                    <label for="address" class="mb-2 block text-sm font-bold text-slate-700">Address</label>
                    <textarea id="address" name="address" rows="3" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-100">{{ old('address', $profile?->address) }}</textarea>
                </div>

                <div>
                    <label for="preferred_work_setup" class="mb-2 block text-sm font-bold text-slate-700">Preferred Work Setup</label>
                    <select id="preferred_work_setup" name="preferred_work_setup" required class="min-h-13 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm outline-none focus:border-brand-500 focus:ring-4 focus:ring-brand-100">
                        @foreach (['any' => 'Any', 'onsite' => 'On-site', 'hybrid' => 'Hybrid', 'remote' => 'Remote'] as $value => $label)
                            <option value="{{ $value }}" @selected(old('preferred_work_setup', $profile?->preferred_work_setup ?? 'any') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="preferred_job_type" class="mb-2 block text-sm font-bold text-slate-700">Preferred Job Type</label>
                    <select id="preferred_job_type" name="preferred_job_type" required class="min-h-13 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm outline-none focus:border-brand-500 focus:ring-4 focus:ring-brand-100">
                        @foreach ([
                            'any' => 'Any',
                            'full_time' => 'Full-time',
                            'part_time' => 'Part-time',
                            'contract' => 'Contract',
                            'internship' => 'Internship',
                            'temporary' => 'Temporary',
                            'freelance' => 'Freelance',
                        ] as $value => $label)
                            <option value="{{ $value }}" @selected(old('preferred_job_type', $profile?->preferred_job_type ?? 'any') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </section>
    </div>

    <aside>
        <div class="sticky top-28 space-y-5">
            <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="text-center">
                    <div class="mx-auto grid size-24 place-items-center overflow-hidden rounded-[2rem] bg-gradient-to-br from-brand-100 to-fuchsia-100">
                        <template x-if="preview">
                            <img :src="preview" alt="{{ $user->full_name }}" class="h-full w-full object-cover">
                        </template>

                        <template x-if="!preview">
                            <span class="font-display text-3xl font-extrabold text-brand-700" x-text="initials"></span>
                        </template>
                    </div>

                    <h2 class="mt-4 font-display text-xl font-extrabold">{{ $user->full_name }}</h2>
                    <p class="mt-1 text-sm text-slate-500">{{ $profile?->headline }}</p>
                </div>

                <div class="mt-6">
                    <div class="flex items-center justify-between text-sm">
                        <span class="font-semibold text-slate-500">Profile Completion</span>
                        <strong class="text-brand-600">{{ $profile?->profile_completion ?? 0 }}%</strong>
                    </div>

                    <div class="mt-3 h-3 overflow-hidden rounded-full bg-slate-100">
                        <div class="h-full rounded-full bg-gradient-to-r from-cyan-500 to-brand-600" style="width: {{ $profile?->profile_completion ?? 0 }}%"></div>
                    </div>
                </div>
            </section>

            <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <h3 class="font-display text-lg font-extrabold">Visibility Settings</h3>

                <div class="mt-5 grid gap-4">
                    <label class="flex cursor-pointer items-start justify-between gap-4">
                        <span>
                            <strong class="block text-sm">Searchable Profile</strong>
                            <small class="mt-1 block leading-5 text-slate-500">Allow employers to discover your profile.</small>
                        </span>
                        <input type="checkbox" name="is_searchable" value="1" @checked(old('is_searchable', $profile?->is_searchable ?? true)) class="mt-1 size-5 rounded border-slate-300 text-brand-600 focus:ring-brand-500">
                    </label>

                    <label class="flex cursor-pointer items-start justify-between gap-4 border-t border-slate-100 pt-4">
                        <span>
                            <strong class="block text-sm">Willing to Relocate</strong>
                            <small class="mt-1 block leading-5 text-slate-500">Show employers that relocation is possible.</small>
                        </span>
                        <input type="checkbox" name="willing_to_relocate" value="1" @checked(old('willing_to_relocate', $profile?->willing_to_relocate)) class="mt-1 size-5 rounded border-slate-300 text-brand-600 focus:ring-brand-500">
                    </label>
                </div>
            </section>

            <button type="submit" class="flex min-h-14 w-full items-center justify-center gap-2 rounded-2xl bg-gradient-to-r from-brand-600 to-fuchsia-600 px-6 text-sm font-extrabold text-white shadow-xl shadow-brand-900/20">
                <i data-lucide="save" class="size-5"></i>
                Save Profile
            </button>
        </div>
    </aside>
</form>
@endsection
