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
        modal.showModal();
        document.body.classList.add('overflow-hidden');
        document.getElementById('quick_company_name')?.focus();
    }

    modal.addEventListener('close', () => {
        document.body.classList.remove('overflow-hidden');
        errorBox?.classList.add('hidden');

        if (errorBox) {
            errorBox.innerHTML = '';
        }
    });

    function escapeHtml(value) {
        return String(value ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    openButton.addEventListener('click', openModal);
    [closeButton, cancelButton].forEach(button => button?.addEventListener('click', () => modal.close()));

    modal.addEventListener('cancel', (event) => {
        if (saveButton.disabled) event.preventDefault();
    });

    form.addEventListener('submit', async function (event) {
        event.preventDefault();
        if (saveButton.disabled) return;

        errorBox?.classList.add('hidden');

        if (errorBox) {
            errorBox.innerHTML = '';
        }

        saveButton.disabled = true;
        closeButton.disabled = true;
        cancelButton.disabled = true;
        saveButton.classList.add('opacity-70', 'cursor-not-allowed');

        const label =
            saveButton.querySelector('span');

        const originalLabel = label.textContent;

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
                        errorBox.scrollIntoView({ block: 'nearest' });
                        errorBox.focus({ preventScroll: true });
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
            modal.close();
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
                errorBox.scrollIntoView({ block: 'nearest' });
                errorBox.focus({ preventScroll: true });
            }
        } finally {
            saveButton.disabled = false;
            closeButton.disabled = false;
            cancelButton.disabled = false;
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
