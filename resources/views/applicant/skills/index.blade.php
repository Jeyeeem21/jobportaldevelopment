@extends('layouts.applicant')

@section('title','My Skills')
@section('page_title','My Skills')


@section('content')
<div class="mx-auto max-w-6xl">

    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <span class="text-xs font-extrabold uppercase tracking-[.22em] text-brand-600">
                Career Profile
            </span>

            <h2 class="mt-2 font-display text-3xl font-extrabold">
                My Skills
            </h2>

            <p class="mt-2 text-sm text-slate-500">
                Add skills, proficiency, and experience to improve your recommended jobs.
            </p>
        </div>
    </div>


    <div class="mt-7 grid gap-7 lg:grid-cols-[360px_1fr]">

        {{-- ADD SKILL --}}
        <form
            action="{{ route('applicant.skills.store') }}"
            method="POST"
            class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm"
        >
            @csrf

            <h3 class="font-display text-xl font-extrabold">
                Add Skill
            </h3>

            <p class="mt-1 text-xs leading-5 text-slate-500">
                Search and select a skill from the list.
            </p>


            {{-- SEARCHABLE SKILL --}}
            <div>
                <label
                    for="skill_id"
                    class="mt-5 block text-xs font-extrabold uppercase tracking-wide text-slate-500"
                >
                    Skill
                </label>

                <select
                    id="skill_id"
                    name="skill_id"
                    required
                    class="mt-2 min-h-13 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm outline-none focus:border-brand-500 focus:ring-4 focus:ring-brand-100"
                >
                    <option value="">Select skill</option>

                    
@foreach($skills as $skill)
<option
                            value="{{ $skill->id }}"
                            @selected(old('skill_id') == $skill->id)
                        >
                            {{ $skill->name }}
                        </option>
@endforeach

                </select>

                @error('skill_id')
                    <p class="mt-2 text-xs font-semibold text-rose-600">
                        {{ $message }}
                    </p>
                @enderror
            </div>


            {{-- PROFICIENCY --}}
            <div>
                <label
                    for="proficiency_level"
                    class="mt-5 block text-xs font-extrabold uppercase tracking-wide text-slate-500"
                >
                    Proficiency Level
                </label>

                <select
                    id="proficiency_level"
                    name="proficiency_level"
                    required
                    class="mt-2 min-h-13 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm outline-none focus:border-brand-500 focus:ring-4 focus:ring-brand-100"
                >
                    @foreach(['beginner','intermediate','advanced','expert'] as $level)
                        <option
                            value="{{ $level }}"
                            @selected(old('proficiency_level', 'beginner') === $level)
                        >
                            {{ ucfirst($level) }}
                        </option>
                    @endforeach
                </select>

                @error('proficiency_level')
                    <p class="mt-2 text-xs font-semibold text-rose-600">
                        {{ $message }}
                    </p>
                @enderror
            </div>


            {{-- EXPERIENCE --}}
            <div>
                <label
                    for="years_experience"
                    class="mt-5 block text-xs font-extrabold uppercase tracking-wide text-slate-500"
                >
                    Years of Experience
                </label>

                <input
                    id="years_experience"
                    type="number"
                    step=".1"
                    min="0"
                    max="60"
                    name="years_experience"
                    value="{{ old('years_experience') }}"
                    placeholder="Example: 2.5"
                    class="mt-2 min-h-13 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm outline-none focus:border-brand-500 focus:ring-4 focus:ring-brand-100"
                >

                @error('years_experience')
                    <p class="mt-2 text-xs font-semibold text-rose-600">
                        {{ $message }}
                    </p>
                @enderror
            </div>


            <button
                type="submit"
                class="mt-5 inline-flex min-h-13 w-full items-center justify-center gap-2 rounded-2xl bg-navy-950 px-5 text-sm font-extrabold text-white transition hover:bg-navy-900"
            >
                <i data-lucide="plus" class="size-4"></i>
                Save Skill
            </button>
        </form>


        {{-- SKILLS LIST --}}
        <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">

            <div class="flex items-center justify-between gap-3">
                <div>
                    <h3 class="font-display text-xl font-extrabold">
                        Skills on Profile
                    </h3>

                    <p class="mt-1 text-xs text-slate-500">
                        {{ $applicantSkills->count() }}
                        skill{{ $applicantSkills->count() === 1 ? '' : 's' }}
                        added
                    </p>
                </div>
            </div>


            <div class="mt-5 grid gap-3">

                @forelse($applicantSkills as $row)

                    <div
                        class="flex flex-col gap-4 rounded-2xl border border-slate-200 p-4 sm:flex-row sm:items-center sm:justify-between"
                    >

                        <div class="min-w-0">
                            <div class="flex items-center gap-2">
                                <span
                                    class="grid size-9 shrink-0 place-items-center rounded-xl bg-brand-50 text-brand-600"
                                >
                                    <i data-lucide="badge-check" class="size-4"></i>
                                </span>

                                <strong class="truncate text-sm text-slate-900">
                                    {{ $row->skill?->name }}
                                </strong>
                            </div>

                            <div class="mt-3 flex flex-wrap gap-2">

                                <span
                                    class="rounded-full bg-brand-50 px-3 py-1 text-xs font-bold capitalize text-brand-700"
                                >
                                    {{ $row->proficiency_level }}
                                </span>

                                @php($years = $row->years_experience ?? $row->years_of_experience)
                                @if ($years !== null)
                                    <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-bold text-slate-600">
                                        {{ rtrim(rtrim(number_format($years, 2), '0'), '.') }} {{ $years == 1 ? 'year' : 'years' }} experience
                                    </span>
                                @endif

                            </div>
                        </div>


                        <form
                            action="{{ route('applicant.skills.destroy', $row) }}"
                            method="POST"
                            onsubmit="return confirm('Remove this skill from your profile?')"
                        >
                            @csrf
                            @method('DELETE')

                            <button
                                type="submit"
                                title="Remove skill"
                                class="grid size-10 place-items-center rounded-xl bg-rose-50 text-rose-600 transition hover:bg-rose-100"
                            >
                                <i data-lucide="trash-2" class="size-4"></i>
                            </button>
                        </form>

                    </div>

                @empty

                    <div
                        class="rounded-2xl border border-dashed border-slate-300 p-10 text-center"
                    >
                        <span
                            class="mx-auto grid size-14 place-items-center rounded-full bg-brand-50 text-brand-600"
                        >
                            <i data-lucide="sparkles" class="size-6"></i>
                        </span>

                        <h4 class="mt-4 font-bold text-slate-900">
                            No skills added yet
                        </h4>

                        <p class="mt-2 text-sm leading-6 text-slate-500">
                            Add your skills to improve your job recommendations.
                        </p>
                    </div>

                @endforelse

            </div>

        </section>

    </div>

</div>
@endsection


@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const skillElement = document.getElementById('skill_id');

    if (!skillElement) {
        return;
    }

    new Choices(skillElement, {
        searchEnabled: true,
        searchChoices: true,
        shouldSort: true,
        itemSelectText: '',
        noResultsText: 'No skills found',
        noChoicesText: 'No skills available',
        searchPlaceholderValue: 'Search skill...',
        placeholder: true,
        placeholderValue: 'Select skill',
        allowHTML: false,
    });
});
</script>
@endpush