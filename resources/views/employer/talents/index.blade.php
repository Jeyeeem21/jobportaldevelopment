@extends('layouts.employer')

@section('title', 'Talent Search')
@section('page_title', 'Talent Search')

@section('content')
<div class="space-y-6">
    <div>
        <p class="text-xs font-extrabold uppercase tracking-[.2em] text-brand-600">Talent Directory</p>
        <h1 class="mt-2 font-display text-3xl font-extrabold text-slate-950">Find applicants by skills</h1>
        <p class="mt-2 text-sm text-slate-500">Only applicants who chose to be searchable are shown. Skill filters only include applicants who made their skills visible.</p>
    </div>

    <form method="GET" class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
        <div class="grid gap-4 lg:grid-cols-[minmax(0,1fr)_minmax(300px,1fr)_auto]">
            <div>
                <label class="mb-2 block text-xs font-bold uppercase tracking-wide text-slate-500">Name / headline</label>
                <input name="q" value="{{ request('q') }}" placeholder="Search applicant..." class="min-h-12 w-full rounded-2xl border border-slate-200 px-4 text-sm outline-none focus:border-brand-500 focus:ring-4 focus:ring-brand-100">
            </div>
            <div>
                <div class="flex items-center justify-between gap-3">
                    <label for="talent_skills" class="block text-xs font-bold uppercase tracking-wide text-slate-500">
                        Skills
                    </label>
                    
                </div>

                <select
                    id="talent_skills"
                    name="skills[]"
                    multiple
                    class="w-full"
                    data-placeholder="Select one or more skills"
                >
                    @foreach($skills as $skill)
                        <option
                            value="{{ $skill->id }}"
                            data-name="{{ $skill->name }}"
                            @selected(in_array((string) $skill->id, collect($selectedSkills)->map(fn ($id) => (string) $id)->all(), true))
                        >
                            {{ $skill->name }}
                        </option>
                    @endforeach
                </select>

                <p class="mt-2 text-xs leading-5 text-slate-400">
                    Type a skill name to search and select multiple skills. All selected skills must match.
                </p>
            </div>
            <div class="flex items-end gap-2">
                <button class="min-h-12 rounded-2xl bg-brand-600 px-5 text-sm font-extrabold text-white">Search</button>
                <a href="{{ route('employer.talents.index') }}" class="grid min-h-12 place-items-center rounded-2xl border border-slate-200 px-4 text-sm font-bold text-slate-600">Reset</a>
            </div>
        </div>
    </form>

    <div class="grid gap-4">
        @forelse($applicants as $applicant)
            @php($profile = $applicant->applicantProfile)
            <article class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex flex-col gap-5 md:flex-row md:items-start md:justify-between">
                    <div class="min-w-0">
                        <h2 class="font-display text-xl font-extrabold text-slate-950">{{ $applicant->full_name }}</h2>
                        <p class="mt-1 font-semibold text-brand-700">{{ $profile?->headline ?: 'Applicant' }}</p>
                        @if($profile?->city || $profile?->country)
                            <p class="mt-2 text-sm text-slate-500">{{ collect([$profile?->city?->name, $profile?->country?->name])->filter()->implode(', ') }}</p>
                        @endif

                        @if($profile?->skills_public)
                            <div class="mt-4 flex flex-wrap gap-2">
                                @foreach($applicant->applicantSkills->take(10) as $item)
                                    <span class="rounded-full bg-cyan-50 px-3 py-1 text-xs font-bold text-cyan-700">{{ $item->skill?->name }}</span>
                                @endforeach
                            </div>
                        @else
                            <p class="mt-4 text-xs font-semibold text-slate-400">Skills are private.</p>
                        @endif
                    </div>
                    <a href="{{ route('employer.talents.show', $applicant) }}" class="inline-flex min-h-11 items-center justify-center rounded-2xl bg-slate-950 px-5 text-sm font-extrabold text-white">View Profile</a>
                </div>
            </article>
        @empty
            <div class="rounded-3xl border border-dashed border-slate-300 bg-white p-10 text-center text-sm text-slate-500">No searchable applicants matched your filters.</div>
        @endforelse
    </div>

    {{ $applicants->links() }}
</div>
@endsection


@push('styles')
<style>
    .talent-skills-choices {
        margin-bottom: 0 !important;
    }

    .talent-skills-choices .choices__inner {
        min-height: 48px !important;
        display: flex !important;
        align-items: center !important;
        flex-wrap: wrap !important;
        gap: 4px !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 1rem !important;
        background: #fff !important;
        padding: 6px 12px !important;
        font-size: .875rem !important;
    }

    .talent-skills-choices.is-focused .choices__inner,
    .talent-skills-choices.is-open .choices__inner {
        border-color: #8b5cf6 !important;
        box-shadow: 0 0 0 4px rgba(139, 92, 246, .10) !important;
    }

    .talent-skills-choices .choices__list--multiple {
        display: flex !important;
        align-items: center !important;
        flex-wrap: wrap !important;
        gap: 6px !important;
    }

    .talent-skills-choices .choices__list--multiple .choices__item {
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

    .talent-skills-choices .choices__list--multiple .choices__button {
        margin-left: 7px !important;
        border-left: 0 !important;
        filter: none !important;
        opacity: .65 !important;
    }

    .talent-skills-choices .choices__input {
        min-width: 150px !important;
        margin: 0 !important;
        padding: 7px 4px !important;
        border: 0 !important;
        background: transparent !important;
        box-shadow: none !important;
        outline: none !important;
        font-size: .875rem !important;
    }

    .talent-skills-choices .choices__list--dropdown,
    .talent-skills-choices .choices__list[aria-expanded] {
        margin-top: 6px !important;
        overflow: hidden;
        border: 1px solid #e2e8f0 !important;
        border-radius: 1rem !important;
        background: #fff !important;
        box-shadow: 0 15px 35px rgba(15, 23, 42, .12) !important;
        z-index: 50 !important;
    }

    .talent-skills-choices .choices__list--dropdown .choices__input,
    .talent-skills-choices .choices__list[aria-expanded] .choices__input {
        width: calc(100% - 24px) !important;
        min-width: 0 !important;
        margin: 12px !important;
        padding: 10px 12px !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: .75rem !important;
        background: #f8fafc !important;
    }

    .talent-skills-choices .choices__list--dropdown .choices__item,
    .talent-skills-choices .choices__list[aria-expanded] .choices__item {
        padding: 11px 16px !important;
        font-size: .875rem !important;
    }

    .talent-skills-choices .choices__list--dropdown .choices__item--selectable.is-highlighted,
    .talent-skills-choices .choices__list[aria-expanded] .choices__item--selectable.is-highlighted {
        background: #f8fafc !important;
    }
</style>
@endpush

@push('scripts')
<script>
(function () {
    function initEmployerTalentSkills() {
        const select = document.getElementById('talent_skills');
        const countLabel = document.getElementById('talent-skills-count');

        if (!select || select.dataset.choicesInitialized === '1') {
            return;
        }

        if (typeof window.Choices === 'undefined') {
            // Vite may still be evaluating app.js. Retry briefly instead of
            // falling back to a second CDN copy of Choices.
            const attempts = Number(select.dataset.choicesAttempts || 0);

            if (attempts < 30) {
                select.dataset.choicesAttempts = String(attempts + 1);
                window.setTimeout(initEmployerTalentSkills, 100);
            } else {
                console.error('Choices.js was not exposed by resources/js/app.js.');
            }

            return;
        }

        const choices = new window.Choices(select, {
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
            choices.containerOuter.element.classList.add('talent-skills-choices');
        }

        function updateSelectedCount() {
            if (!countLabel) {
                return;
            }

            const values = choices.getValue(true);
            const count = Array.isArray(values)
                ? values.length
                : (values ? 1 : 0);

            countLabel.innerHTML = `
                <i data-lucide="badge-check" class="size-3.5"></i>
                ${count} Selected
            `;

            if (window.lucide) {
                window.lucide.createIcons();
            }
        }

        select.addEventListener('change', updateSelectedCount);
        select.addEventListener('addItem', updateSelectedCount);
        select.addEventListener('removeItem', updateSelectedCount);

        updateSelectedCount();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initEmployerTalentSkills, { once: true });
    } else {
        initEmployerTalentSkills();
    }
})();
</script>
@endpush

