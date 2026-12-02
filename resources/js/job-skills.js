import Choices from 'choices.js';
import 'choices.js/public/assets/styles/choices.min.css';

function escapeHtml(value) {
    return String(value ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

function initJobSkills() {
    const select = document.getElementById('job_skills');

    if (!select || select.dataset.choicesInitialized === '1') {
        return;
    }

    const previewList = document.getElementById('job-skills-preview-list');
    const emptyPreview = document.getElementById('job-skills-empty-preview');
    const countLabel = document.getElementById('job-skills-count');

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
        classNames: {
            containerOuter: ['choices', 'job-skills-choices'],
            containerInner: ['choices__inner'],
            input: ['choices__input'],
            inputCloned: ['choices__input--cloned'],
            list: ['choices__list'],
            listItems: ['choices__list--multiple'],
            listSingle: ['choices__list--single'],
            listDropdown: ['choices__list--dropdown'],
            item: ['choices__item'],
            itemSelectable: ['choices__item--selectable'],
            itemDisabled: ['choices__item--disabled'],
            itemChoice: ['choices__item--choice'],
            placeholder: ['choices__placeholder'],
            group: ['choices__group'],
            groupHeading: ['choices__heading'],
            button: ['choices__button'],
            activeState: ['is-active'],
            focusState: ['is-focused'],
            openState: ['is-open'],
            disabledState: ['is-disabled'],
            highlightedState: ['is-highlighted'],
            selectedState: ['is-selected'],
            flippedState: ['is-flipped'],
            loadingState: ['is-loading'],
            noResults: ['has-no-results'],
            noChoices: ['has-no-choices'],
        },
    });

    select.dataset.choicesInitialized = '1';

    function updatePreview() {
        if (!previewList || !emptyPreview || !countLabel) {
            return;
        }

        const selected = Array.from(select.selectedOptions)
            .filter(option => option.value);

        countLabel.innerHTML = `
            <i data-lucide="badge-check" class="size-3.5"></i>
            ${selected.length} Selected
        `;

        previewList.innerHTML = '';

        emptyPreview.classList.toggle('hidden', selected.length > 0);
        previewList.classList.toggle('hidden', selected.length === 0);

        selected.forEach(option => {
            const skillName = option.dataset.name || option.textContent.trim();

            const item = document.createElement('div');
            item.className =
                'rounded-2xl border border-slate-200 bg-white p-4 shadow-sm';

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

    select.addEventListener('change', updatePreview);
    select.addEventListener('addItem', updatePreview);
    select.addEventListener('removeItem', updatePreview);
    updatePreview();

    const dialog = document.getElementById('add-job-skill-dialog');
    const openButton = document.querySelector('[data-add-job-skill]');
    if (!dialog || !openButton) return;

    const form = dialog.querySelector('[data-job-skill-form]');
    const input = form.elements.name;
    const error = form.querySelector('[data-job-skill-error]');
    const submit = form.querySelector('[type="submit"]');
    const cancel = form.querySelector('[data-job-skill-cancel]');

    openButton.addEventListener('click', () => {
        form.reset();
        error.hidden = true;
        dialog.showModal();
    });
    cancel.addEventListener('click', () => dialog.close());
    dialog.addEventListener('cancel', (event) => {
        if (submit.disabled) event.preventDefault();
    });

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        if (submit.disabled) return;

        submit.disabled = true;
        cancel.disabled = true;
        error.hidden = true;
        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: { Accept: 'application/json' },
                body: new FormData(form),
            });
            const result = await response.json().catch(() => null);
            if (!response.ok || !result?.id) {
                throw new Error(result?.errors?.name?.[0] ?? result?.message ?? 'Could not save the skill. Try again.');
            }

            const value = String(result.id);
            if (!Array.from(select.options).some((option) => option.value === value)) {
                choices.setChoices([{ value, label: result.name }], 'value', 'label');
            }
            choices.clearInput();
            choices.setChoiceByValue(value);
            updatePreview();
            dialog.close();
        } catch (failure) {
            error.textContent = failure.message;
            error.hidden = false;
            input.focus();
        } finally {
            submit.disabled = false;
            cancel.disabled = false;
        }
    });
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initJobSkills);
} else {
    initJobSkills();
}
