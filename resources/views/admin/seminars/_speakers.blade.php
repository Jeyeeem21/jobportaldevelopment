<section id="seminar-speakers" class="scroll-mt-24 overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm"
    x-data="seminarSpeakers(@js(old('additional_speakers', $seminar->additional_speakers ?? [])))">
    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-100 px-6 py-5 sm:px-8">
        <div class="flex items-center gap-3">
            <span class="grid size-11 shrink-0 place-items-center rounded-2xl bg-brand-50 text-brand-600"><i data-lucide="users-round" class="size-5"></i></span>
            <div><h2 class="font-display text-xl font-extrabold">Speakers <span class="ml-1 text-sm font-bold text-brand-600" x-text="'(' + (speakers.length + 1) + ')'">(1)</span></h2><p class="mt-1 text-sm text-slate-500">Add the people leading this seminar.</p></div>
        </div>
        <button type="button" @click="add()" :disabled="speakers.length >= 10" class="inline-flex min-h-11 items-center gap-2 rounded-xl bg-brand-600 px-4 text-sm font-bold text-white transition hover:bg-brand-700 disabled:cursor-not-allowed disabled:opacity-50"><span aria-hidden="true">+</span> Add Speaker</button>
    </div>
    <div class="space-y-5 p-6 sm:p-8" x-ref="speakerList">
        <fieldset class="rounded-2xl border border-brand-200 bg-brand-50/40 p-5">
            <legend class="px-2 text-xs font-extrabold uppercase tracking-wider text-brand-700">Speaker 1 · Lead speaker</legend>
            <div class="mb-5 flex items-center gap-3">
                @if($seminar->speaker_photo)
                    <img src="{{ asset('storage/'.$seminar->speaker_photo) }}" alt="{{ $seminar->speaker_name }}" class="size-12 shrink-0 rounded-2xl object-cover">
                @else
                    <span class="grid size-12 shrink-0 place-items-center rounded-2xl bg-white text-brand-500"><i data-lucide="user-round" class="size-5"></i></span>
                @endif
                <p class="text-sm text-slate-500">At least one speaker is required. You can edit their details at any time.</p>
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                <label for="speaker_name" class="text-sm font-bold">Full name <span class="text-rose-500">*</span><input id="speaker_name" name="speaker_name" value="{{ old('speaker_name', $seminar->speaker_name) }}" required maxlength="180" placeholder="e.g. Maria Santos" class="mt-2 min-h-12 w-full rounded-xl border border-slate-200 bg-white px-4 font-normal"></label>
                <label for="speaker_title" class="text-sm font-bold">Position / expertise<input id="speaker_title" name="speaker_title" value="{{ old('speaker_title', $seminar->speaker_title) }}" maxlength="180" placeholder="e.g. Career Coach" class="mt-2 min-h-12 w-full rounded-xl border border-slate-200 bg-white px-4 font-normal"></label>
                <label for="speaker_company" class="text-sm font-bold">Company / organization<input id="speaker_company" name="speaker_company" value="{{ old('speaker_company', $seminar->speaker_company) }}" maxlength="180" placeholder="Organization name" class="mt-2 min-h-12 w-full rounded-xl border border-slate-200 bg-white px-4 font-normal"></label>
                <label for="speaker_photo" class="text-sm font-bold">Photo <span class="font-normal text-slate-400">(optional)</span><input id="speaker_photo" type="file" name="speaker_photo" accept="image/jpeg,image/png,image/webp" class="mt-2 block min-h-12 w-full rounded-xl border border-slate-200 bg-white p-2 text-xs font-normal"><span class="mt-1 block text-xs font-normal text-slate-400">JPG, PNG or WEBP. Up to 3 MB. Leave empty to keep the current photo.</span></label>
            </div>
        </fieldset>
        <template x-for="(speaker, index) in speakers" :key="speaker.key">
            <fieldset class="rounded-2xl border border-slate-200 bg-slate-50/70 p-5">
                <legend class="px-2 text-xs font-extrabold uppercase tracking-wider text-slate-500" x-text="'Speaker ' + (index + 2)"></legend>
                <div class="mb-4 flex items-center justify-between gap-3">
                    <strong class="min-w-0 truncate text-sm text-slate-700" x-text="speaker.name || 'New speaker'"></strong>
                    <button type="button" @click="remove(speaker.key)" :aria-label="'Remove speaker ' + (index + 2)" class="min-h-10 shrink-0 rounded-xl px-3 text-xs font-bold text-rose-600 hover:bg-rose-50">Remove Speaker</button>
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <label class="text-sm font-bold">Full name <span class="text-rose-500">*</span><input x-model="speaker.name" :name="'additional_speakers[' + index + '][name]'" required maxlength="180" placeholder="Speaker's full name" class="mt-2 min-h-12 w-full rounded-xl border border-slate-200 bg-white px-4 font-normal"></label>
                    <label class="text-sm font-bold">Position / expertise<input x-model="speaker.title" :name="'additional_speakers[' + index + '][title]'" maxlength="180" placeholder="Position or area of expertise" class="mt-2 min-h-12 w-full rounded-xl border border-slate-200 bg-white px-4 font-normal"></label>
                    <label class="text-sm font-bold sm:col-span-2">Company / organization<input x-model="speaker.company" :name="'additional_speakers[' + index + '][company]'" maxlength="180" placeholder="Organization name" class="mt-2 min-h-12 w-full rounded-xl border border-slate-200 bg-white px-4 font-normal"></label>
                </div>
            </fieldset>
        </template>
        <div x-show="speakers.length === 0" class="rounded-2xl border border-dashed border-slate-200 p-5 text-center text-sm text-slate-500">One speaker is ready. Use <strong class="text-brand-600">Add Speaker</strong> if more people will join.</div>
        <p class="text-xs text-slate-400">Up to 11 speakers per seminar, including the lead speaker. All names and details appear on the seminar page after saving.</p>
    </div>
</section>
