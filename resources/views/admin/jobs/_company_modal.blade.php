{{-- Quick Add Company Modal --}}
<div
    id="company-modal"
    class="fixed inset-0 z-[100] hidden items-center justify-center bg-slate-950/60 p-4 backdrop-blur-sm"
    aria-hidden="true"
>
    <div class="max-h-[90vh] w-full max-w-2xl overflow-y-auto rounded-3xl bg-white shadow-2xl">
        <div class="sticky top-0 z-10 flex items-start justify-between gap-4 border-b border-slate-200 bg-white px-6 py-5">
            <div>
                <span class="text-xs font-extrabold uppercase tracking-[.2em] text-emerald-600">
                    Quick Company Setup
                </span>

                <h3 class="mt-2 font-display text-2xl font-extrabold text-slate-950">
                    Add New Company
                </h3>

                <p class="mt-1 text-sm text-slate-500">
                    Save a company without leaving the job creation page.
                </p>
            </div>

            <button
                type="button"
                id="close-company-modal"
                class="grid size-10 shrink-0 place-items-center rounded-xl bg-slate-100 text-slate-500 transition hover:bg-slate-200"
                aria-label="Close modal"
            >
                <i data-lucide="x" class="size-5"></i>
            </button>
        </div>

        <form
            id="quick-company-form"
            action="{{ route('admin.companies.quick-store') }}"
            method="POST"
            onsubmit="submitQuickCompany(event)"
            class="p-6"
        >
            @csrf

            <div
                id="company-form-errors"
                class="mb-5 hidden rounded-2xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-700"
            ></div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label for="quick_company_name" class="mb-2 block text-sm font-bold">
                        Company Name <span class="text-rose-500">*</span>
                    </label>
                    <input
                        id="quick_company_name"
                        name="name"
                        type="text"
                        required
                        maxlength="255"
                        placeholder="e.g. ABC Technologies Inc."
                        class="min-h-13 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm outline-none focus:border-brand-500 focus:ring-4 focus:ring-brand-100"
                    >
                </div>

                <div>
                    <label for="quick_company_email" class="mb-2 block text-sm font-bold">Email</label>
                    <input
                        id="quick_company_email"
                        name="email"
                        type="email"
                        maxlength="255"
                        placeholder="company@example.com"
                        class="min-h-13 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm outline-none focus:border-brand-500 focus:ring-4 focus:ring-brand-100"
                    >
                </div>

                <div>
                    <label for="quick_company_phone" class="mb-2 block text-sm font-bold">Phone</label>
                    <input
                        id="quick_company_phone"
                        name="phone"
                        type="text"
                        maxlength="50"
                        placeholder="09xx xxx xxxx"
                        class="min-h-13 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm outline-none focus:border-brand-500 focus:ring-4 focus:ring-brand-100"
                    >
                </div>

                <div class="sm:col-span-2">
                    <label for="quick_company_website" class="mb-2 block text-sm font-bold">Website</label>
                    <input
                        id="quick_company_website"
                        name="website"
                        type="url"
                        maxlength="255"
                        placeholder="https://example.com"
                        class="min-h-13 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm outline-none focus:border-brand-500 focus:ring-4 focus:ring-brand-100"
                    >
                </div>

                <div class="sm:col-span-2">
                    <label for="quick_company_address" class="mb-2 block text-sm font-bold">Address</label>
                    <textarea
                        id="quick_company_address"
                        name="address"
                        rows="3"
                        maxlength="1000"
                        placeholder="Company address"
                        class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-brand-500 focus:ring-4 focus:ring-brand-100"
                    ></textarea>
                </div>
            </div>

            <div class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                <button
                    type="button"
                    id="cancel-company-modal"
                    class="min-h-12 rounded-xl border border-slate-200 bg-white px-5 text-sm font-extrabold text-slate-600 transition hover:bg-slate-50"
                >
                    Cancel
                </button>

                <button
                    type="submit"
                    id="save-company-button"
                    class="inline-flex min-h-12 items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-emerald-600 to-cyan-600 px-5 text-sm font-extrabold text-white shadow-lg"
                >
                    <i data-lucide="building-2" class="size-4"></i>
                    <span>Save & Select Company</span>
                </button>
            </div>
        </form>
    </div>
</div>
<script>
function openCompanyModal() {
    const modal = document.getElementById('company-modal');

    modal.classList.remove('hidden');
    modal.classList.add('flex');
    document.body.classList.add('overflow-hidden');

    setTimeout(() => {
        document.getElementById('quick_company_name')?.focus();
    }, 100);
}

function closeCompanyModal() {
    const modal = document.getElementById('company-modal');

    modal.classList.add('hidden');
    modal.classList.remove('flex');
    document.body.classList.remove('overflow-hidden');
}

async function submitQuickCompany(event) {
    // IMPORTANT: pigilan ang normal browser form submission
    event.preventDefault();

    const form = event.target;
    const button = document.getElementById('save-company-button');
    const errorBox = document.getElementById('company-form-errors');
    const companySelect = document.getElementById('company_id');

    errorBox.innerHTML = '';
    errorBox.classList.add('hidden');

    button.disabled = true;

    const originalButton = button.innerHTML;

    button.innerHTML = `
        <span>Saving...</span>
    `;

    try {
        const response = await fetch(form.action, {
            method: 'POST',

            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },

            body: new FormData(form)
        });

        const data = await response.json();

        // Validation errors
        if (response.status === 422) {

            let html = `
                <p class="font-bold mb-2">
                    Please check the following:
                </p>

                <ul class="list-disc pl-5 space-y-1">
            `;

            Object.values(data.errors).forEach(errors => {
                errors.forEach(error => {
                    html += `<li>${error}</li>`;
                });
            });

            html += `</ul>`;

            errorBox.innerHTML = html;
            errorBox.classList.remove('hidden');

            return;
        }

        if (!response.ok) {
            throw new Error(
                data.message || 'Unable to add company.'
            );
        }

        // ==========================================
        // ADD NEW COMPANY TO DROPDOWN
        // ==========================================

        const company = data.company;

        const option = new Option(
            company.name,
            company.id,
            true,
            true
        );

        companySelect.add(option);

        // Automatically select newly-created company
        companySelect.value = company.id;

        companySelect.dispatchEvent(
            new Event('change', {
                bubbles: true
            })
        );

        // Clear modal fields
        form.reset();

        // Close modal
        closeCompanyModal();

        console.log(
            'Company created and selected:',
            company
        );

    } catch (error) {

        errorBox.innerHTML = `
            <strong>Unable to add company.</strong>
            <div class="mt-1">
                ${error.message}
            </div>
        `;

        errorBox.classList.remove('hidden');

    } finally {

        button.disabled = false;
        button.innerHTML = originalButton;
    }
}
</script>