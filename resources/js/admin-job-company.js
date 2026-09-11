function initAdminJobCompanyQuickCreate() {
    const modal = document.getElementById('company-modal');
    const openButton = document.getElementById('open-company-modal');
    const closeButton = document.getElementById('close-company-modal');
    const cancelButton = document.getElementById('cancel-company-modal');
    const form = document.getElementById('quick-company-form');
    const companySelect = document.getElementById('company_id');
    const errorBox = document.getElementById('company-form-errors');
    const saveButton = document.getElementById('save-company-button');

    if (
        !modal ||
        !openButton ||
        !form ||
        !companySelect
    ) {
        return;
    }

    function openModal() {
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        modal.setAttribute('aria-hidden', 'false');
        document.body.classList.add('overflow-hidden');

        setTimeout(() => {
            document
                .getElementById('quick_company_name')
                ?.focus();
        }, 50);
    }

    function closeModal() {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        modal.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('overflow-hidden');

        errorBox?.classList.add('hidden');

        if (errorBox) {
            errorBox.innerHTML = '';
        }
    }

    function escapeHtml(value) {
        return String(value ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    openButton.addEventListener('click', openModal);
    closeButton?.addEventListener('click', closeModal);
    cancelButton?.addEventListener('click', closeModal);

    modal.addEventListener('click', function (event) {
        if (event.target === modal) {
            closeModal();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (
            event.key === 'Escape'
            && !modal.classList.contains('hidden')
        ) {
            closeModal();
        }
    });

    form.addEventListener('submit', async function (event) {
        event.preventDefault();

        errorBox?.classList.add('hidden');

        if (errorBox) {
            errorBox.innerHTML = '';
        }

        saveButton.disabled = true;
        saveButton.classList.add('opacity-70', 'cursor-not-allowed');

        const label =
            saveButton.querySelector('span');

        const originalLabel =
            label?.textContent ?? 'Save & Select Company';

        if (label) {
            label.textContent = 'Saving...';
        }

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: new FormData(form),
            });

            const data = await response.json();

            if (!response.ok) {
                if (
                    response.status === 422
                    && data.errors
                ) {
                    const errors = Object.values(data.errors)
                        .flat()
                        .map(message => `
                            <li>${escapeHtml(message)}</li>
                        `)
                        .join('');

                    if (errorBox) {
                        errorBox.innerHTML = `
                            <p class="font-extrabold">
                                Please correct the following:
                            </p>
                            <ul class="mt-2 list-disc space-y-1 pl-5">
                                ${errors}
                            </ul>
                        `;

                        errorBox.classList.remove('hidden');
                    }

                    return;
                }

                throw new Error(
                    data.message || 'Unable to create company.'
                );
            }

            const company = data.company;

            let option = Array.from(companySelect.options)
                .find(item => String(item.value) === String(company.id));

            if (!option) {
                option = new Option(
                    company.name,
                    company.id,
                    true,
                    true
                );

                companySelect.add(option);
            }

            companySelect.value = String(company.id);

            companySelect.dispatchEvent(
                new Event('change', {
                    bubbles: true,
                })
            );

            form.reset();
            closeModal();
        } catch (error) {
            if (errorBox) {
                errorBox.innerHTML = `
                    <p class="font-extrabold">
                        Unable to add company.
                    </p>
                    <p class="mt-1">
                        ${escapeHtml(error.message)}
                    </p>
                `;

                errorBox.classList.remove('hidden');
            }
        } finally {
            saveButton.disabled = false;
            saveButton.classList.remove(
                'opacity-70',
                'cursor-not-allowed'
            );

            if (label) {
                label.textContent = originalLabel;
            }
        }
    });
}

if (document.readyState === 'loading') {
    document.addEventListener(
        'DOMContentLoaded',
        initAdminJobCompanyQuickCreate
    );
} else {
    initAdminJobCompanyQuickCreate();
}
