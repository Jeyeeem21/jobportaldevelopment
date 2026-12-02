@props(['openOnLoad' => false])

@php($setupMessage = auth()->user()->jobPostingSetupMessage())

@if ($setupMessage)
    <div class="contents" x-data>
        <a href="{{ route('employer.jobs.create') }}" {{ $attributes }} aria-haspopup="dialog"
            @click.prevent="$refs.setupDialog.showModal()">
            {{ $slot }}
        </a>

        <dialog x-ref="setupDialog" aria-label="Company setup required"
            @if ($openOnLoad || (request()->routeIs('employer.dashboard') && session('showJobPostingSetup')))
                x-init="$el.showModal()"
            @endif
            class="m-auto w-[calc(100%_-_2rem)] max-w-md rounded-2xl bg-white p-6 text-slate-900 shadow-xl backdrop:bg-slate-950/60">
            <h2 class="font-display text-xl font-extrabold">Company setup required</h2>
            <p class="mt-3 text-sm leading-6 text-slate-600">{{ $setupMessage }}</p>
            <div class="mt-6 flex flex-wrap justify-end gap-3">
                <form method="dialog">
                    <button autofocus class="min-h-11 rounded-xl border border-slate-200 px-4 text-sm font-bold">Close</button>
                </form>
                <a href="{{ route('employer.company.edit') }}" class="inline-flex min-h-11 items-center rounded-xl bg-brand-700 px-4 text-sm font-bold text-white">
                    Company Profile
                </a>
            </div>
        </dialog>
    </div>
@else
    <a href="{{ route('employer.jobs.create') }}" {{ $attributes }}>{{ $slot }}</a>
@endif
