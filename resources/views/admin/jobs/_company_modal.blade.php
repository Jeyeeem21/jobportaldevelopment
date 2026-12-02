<dialog id="company-modal" aria-labelledby="company-modal-title"
    class="m-auto max-h-[calc(100dvh_-_2rem)] w-[calc(100%_-_2rem)] max-w-3xl overflow-y-auto overscroll-contain rounded-3xl bg-slate-50 shadow-2xl backdrop:bg-slate-950/60">
    <div class="sticky top-0 z-10 flex items-center justify-between gap-4 border-b border-slate-200 bg-white px-5 py-4 sm:px-6">
        <h2 id="company-modal-title" class="flex items-center gap-3 font-display text-xl font-extrabold text-slate-900 sm:text-2xl">
            <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-brand-50 text-brand-700">
                <i data-lucide="building-2" class="size-5" aria-hidden="true"></i>
            </span>
            Add company
        </h2>
        <button type="button" id="close-company-modal" aria-label="Close Add Company"
            class="grid size-10 shrink-0 place-items-center rounded-xl bg-slate-100 text-slate-600 hover:bg-slate-200">
            <i data-lucide="x" class="size-5" aria-hidden="true"></i>
        </button>
    </div>

    <form id="quick-company-form" action="{{ route('admin.companies.quick-store') }}" method="POST">
        @csrf
        <div class="p-4 sm:p-6">
            <div id="company-form-errors" role="alert" tabindex="-1"
                class="mb-5 hidden scroll-mt-24 rounded-2xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-700"></div>
            <x-admin.company-fields :quick="true" />
        </div>

        <div class="sticky bottom-0 flex flex-col-reverse gap-2 border-t border-slate-200 bg-white px-5 py-3 sm:flex-row sm:justify-end sm:px-6">
            <button type="button" id="cancel-company-modal"
                class="min-h-11 rounded-xl border border-slate-200 px-4 text-sm font-bold text-slate-700 hover:bg-slate-50">
                Cancel
            </button>
            <button type="submit" id="save-company-button"
                class="inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-brand-700 px-5 text-sm font-bold text-white hover:bg-brand-800">
                <i data-lucide="save" class="size-4" aria-hidden="true"></i>
                <span>Save &amp; select company</span>
            </button>
        </div>
    </form>
</dialog>
