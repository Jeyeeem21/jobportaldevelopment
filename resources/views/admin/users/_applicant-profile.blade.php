@if ($user->isApplicant())
    @php($profile = $user->applicantProfile)

    <x-admin.detail-card title="Applicant Profile" icon="id-card">
        @if ($profile)
            <x-admin.detail-fields :humanize="true" :fields="[
                'Headline' => $profile->headline,
                'Date of Birth' => $profile->date_of_birth?->format('F d, Y'),
                'Age' => $profile->age,
                'Gender' => $profile->gender,
                'Civil Status' => $profile->civil_status,
                'Nationality' => $profile->nationality,
            ]" />
            <h3 class="mt-5 border-t border-slate-100 pt-5 text-sm font-bold text-slate-900">About</h3>
            <p class="mt-2 whitespace-pre-line break-words text-sm leading-7 text-slate-700">{{ $profile->professional_summary ?: 'Not provided' }}</p>
        @else
            <p class="text-sm text-slate-500">No applicant profile submitted yet.</p>
        @endif
    </x-admin.detail-card>

    @if ($profile)
        <div class="grid gap-6 lg:grid-cols-2">
            <x-admin.detail-card title="Location" icon="map-pin">
                <x-admin.detail-fields :humanize="true" :fields="[
                    'Address' => $profile->address,
                    'City' => $profile->city?->name,
                    'Country' => $profile->country?->name,
                    'Postal Code' => $profile->postal_code,
                ]" />
            </x-admin.detail-card>

            <x-admin.detail-card title="Profile Visibility" icon="eye">
                <x-admin.detail-fields :humanize="true" :fields="[
                    'Searchable Profile' => $profile->is_searchable ? 'Yes' : 'No',
                    'Public Skills' => $profile->skills_public ? 'Yes' : 'No',
                    'Profile Completion' => $profile->profile_completion.'%',
                ]" />
            </x-admin.detail-card>
        </div>

        <x-admin.detail-card title="Career Preferences" icon="sliders-horizontal">
            <x-admin.detail-fields :humanize="true" :fields="[
                'Years of Experience' => $profile->years_of_experience,
                'Employment Status' => $profile->employment_status,
                'Preferred Work Setup' => $profile->preferred_work_setup,
                'Preferred Job Type' => $profile->preferred_job_type,
                'Current Salary' => $profile->current_salary,
                'Expected Salary' => $profile->expected_salary,
                'Willing to Relocate' => $profile->willing_to_relocate ? 'Yes' : 'No',
            ]" />
        </x-admin.detail-card>
    @endif

    <x-admin.detail-card title="Skills" icon="wrench">
        <ul class="flex flex-wrap gap-2 text-sm">
            @forelse ($user->applicantSkills as $skill)
                <li class="max-w-full break-words rounded-xl bg-slate-100 px-3 py-2 text-slate-700">
                    <strong>{{ $skill->skill?->name }}</strong>
                    · {{ ucfirst($skill->proficiency_level) }}
                    · {{ $skill->years_experience ?? $skill->years_of_experience ?? 0 }} years
                </li>
            @empty
                <li class="text-slate-500">No skills provided.</li>
            @endforelse
        </ul>
    </x-admin.detail-card>

    <x-admin.detail-card title="Work Experience" icon="briefcase-business">
        <div class="space-y-3">
            @forelse ($user->experiences as $experience)
                <div class="rounded-xl border border-slate-200 p-4 text-sm">
                    <p class="break-words text-slate-700"><strong class="text-slate-900">{{ $experience->job_title }}</strong> at {{ $experience->company_name }}</p>
                    <p class="mt-1 text-slate-500">{{ $experience->started_at?->format('M Y') }} — {{ $experience->is_current ? 'Present' : $experience->ended_at?->format('M Y') }}</p>
                    <p class="mt-2 whitespace-pre-line break-words text-slate-700">{{ $experience->description }}</p>
                </div>
            @empty
                <p class="text-sm text-slate-500">No work experience provided.</p>
            @endforelse
        </div>
    </x-admin.detail-card>

    <x-admin.detail-card title="Education" icon="graduation-cap">
        <div class="space-y-3">
            @forelse ($user->educations as $education)
                <div class="rounded-xl border border-slate-200 p-4 text-sm">
                    <p class="break-words text-slate-700"><strong class="text-slate-900">{{ $education->school_name }}</strong> · {{ $education->educationLevel?->name }}</p>
                    <p class="mt-1 break-words text-slate-700">{{ $education->course }} {{ $education->field_of_study }}</p>
                    <p class="mt-1 text-slate-500">{{ $education->started_at?->format('M Y') }} — {{ $education->is_current ? 'Present' : $education->ended_at?->format('M Y') }}</p>
                    <p class="mt-2 whitespace-pre-line break-words text-slate-700">{{ $education->description }}</p>
                </div>
            @empty
                <p class="text-sm text-slate-500">No education provided.</p>
            @endforelse
        </div>
    </x-admin.detail-card>

    <x-admin.detail-card title="Resumes" icon="file-text">
        <ul class="space-y-3 text-sm">
            @forelse ($user->resumes as $resume)
                <li class="rounded-xl border border-slate-200 p-4">
                    <p class="break-words font-bold text-slate-900">{{ $resume->title }}</p>
                    <p class="mt-1 break-words text-slate-500">{{ $resume->file_name }} · {{ $resume->is_public ? 'Public' : 'Private' }}{{ $resume->is_default ? ' · Default' : '' }}</p>
                </li>
            @empty
                <li class="text-slate-500">No resumes uploaded.</li>
            @endforelse
        </ul>
    </x-admin.detail-card>
@endif
