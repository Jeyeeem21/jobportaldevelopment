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
            <a
                href="{{ route('applicant.jobs.apply.create', $job) }}"
                class="group inline-flex min-h-14 w-full items-center justify-center gap-3 rounded-2xl bg-gradient-to-r from-brand-500 to-fuchsia-500 px-6 text-sm font-extrabold text-white shadow-xl shadow-brand-950/30 transition hover:-translate-y-0.5"
            >
                Apply for this Job

                <i
                    data-lucide="send"
                    class="size-5 transition-transform group-hover:translate-x-1"
                ></i>
            </a>
        @else
            <div class="rounded-2xl border border-white/15 bg-white/10 p-4 text-center text-sm font-semibold text-slate-300">
                This job is no longer accepting applications.
            </div>
        @endif
    @endif
@endauth
