{{--
    This button is visible only to authenticated applicants.

    Required variable:
    $job

    Optional variable:
    $existingApplication
--}}

@auth
    @if (auth()->user()->isApplicant())
        @if ($existingApplication ?? false)
            <a
                href="{{ route('applicant.applications.show', $existingApplication) }}"
                class="inline-flex min-h-14 w-full items-center justify-center gap-3 rounded-2xl border border-white/15 bg-white/10 px-6 text-sm font-extrabold text-white backdrop-blur transition hover:bg-white/15"
            >
                <i data-lucide="file-check-2" class="size-5"></i>

                <span>
                    Application:
                    {{ ucwords(str_replace('_', ' ', $existingApplication->status)) }}
                </span>
            </a>
        @elseif (
            $job->status === 'published'
            && $job->approval_status === 'approved'
            && \App\Models\SiteSetting::getValue('application_enabled', true)
            && (
                ! $job->application_deadline
                || $job->application_deadline->isFuture()
                || $job->application_deadline->isToday()
            )
        )
            @php($blocker = \App\Support\ApplicationSetup::blocker(auth()->user(), $job))
            <div x-data>
            <a
                @if ($blocker) aria-haspopup="dialog" @click.prevent="$refs.applicationSetup.showModal()" @endif
                href="{{ route('applicant.jobs.apply.create', $job) }}"
                class="group inline-flex min-h-14 w-full items-center justify-center gap-3 rounded-2xl bg-gradient-to-r from-brand-500 to-fuchsia-500 px-6 text-sm font-extrabold text-white shadow-xl shadow-brand-950/30 transition hover:-translate-y-0.5"
            >
                Apply for this Job

                <i
                    data-lucide="send"
                    class="size-5 transition-transform group-hover:translate-x-1"
                ></i>
            </a>

                @if ($blocker)
                    <dialog x-ref="applicationSetup" aria-label="Before you apply"
                        @if (session('showApplicationSetup')) x-init="$el.showModal()" @endif
                        class="m-auto w-[calc(100%_-_2rem)] max-w-md rounded-2xl bg-white p-6 text-slate-900 shadow-xl backdrop:bg-slate-950/60">
                        <h2 class="font-display text-xl font-extrabold">Before you apply</h2>
                        <p class="mt-3 text-sm leading-6 text-slate-600">{{ $blocker['message'] }}</p>
                        <div class="mt-6 flex flex-wrap justify-end gap-3">
                            <form method="dialog">
                                <button autofocus class="min-h-11 rounded-xl border border-slate-200 px-4 text-sm font-bold">Close</button>
                            </form>
                            <a href="{{ $blocker['url'] }}" class="inline-flex min-h-11 items-center rounded-xl bg-brand-700 px-4 text-sm font-bold text-white">{{ $blocker['action'] }}</a>
                        </div>
                    </dialog>
                @endif
            </div>
        @else
            <div class="rounded-2xl border border-white/15 bg-white/10 p-4 text-center text-sm font-semibold text-slate-300">
                This job is no longer accepting applications.
            </div>
        @endif
    @endif
@endauth
