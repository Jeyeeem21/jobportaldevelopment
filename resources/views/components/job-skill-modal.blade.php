@props(['action'])

<dialog id="add-job-skill-dialog" aria-labelledby="add-job-skill-title"
    class="m-auto w-[calc(100%_-_2rem)] max-w-md rounded-3xl border border-slate-200 bg-white p-6 shadow-xl backdrop:bg-slate-950/55">
    <h2 id="add-job-skill-title" class="font-display text-xl font-extrabold text-slate-900">Add a skill</h2>
    <form action="{{ $action }}" method="POST" class="mt-5 space-y-4" data-job-skill-form>
        @csrf
        <div>
            <label for="new-job-skill-name" class="mb-2 block text-sm font-bold text-slate-700">Skill name</label>
            <input id="new-job-skill-name" name="name" required maxlength="150" autofocus
                class="min-h-12 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 text-sm">
            <p data-job-skill-error role="alert" class="mt-2 text-sm text-rose-700" hidden></p>
        </div>
        <div class="flex justify-end gap-2">
            <button type="button" data-job-skill-cancel class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-bold text-slate-700">Cancel</button>
            <button type="submit" class="rounded-xl bg-brand-700 px-4 py-2 text-sm font-bold text-white disabled:opacity-60">Save skill</button>
        </div>
    </form>
</dialog>
