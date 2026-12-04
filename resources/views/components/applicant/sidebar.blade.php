<aside
    data-portal-role="applicant"
    class="fixed inset-y-0 left-0 z-50 flex w-[280px] -translate-x-full flex-col bg-navy-950 text-white shadow-2xl transition-transform duration-300 lg:sticky lg:top-0 lg:h-screen lg:translate-x-0"
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
>
    <div class="flex h-20 shrink-0 items-center justify-between border-b border-white/10 px-6">
        <a href="{{ route('applicant.dashboard') }}" class="flex min-w-0 items-center gap-3">
            @if (!empty($siteSettings['logo']))
                <span class="grid size-11 shrink-0 place-items-center overflow-hidden rounded-2xl bg-white shadow-lg ring-1 ring-white/10">
                    <img
                        src="{{ asset('storage/'.$siteSettings['logo']) }}"
                        alt="{{ $siteSettings['name'] ?? config('app.name', 'JobPortal') }} logo"
                        class="h-full w-full object-contain p-1"
                    >
                </span>
            @else
                <span class="grid size-11 shrink-0 place-items-center rounded-2xl bg-gradient-to-br from-emerald-400 via-cyan-500 to-blue-600 shadow-lg">
                    <i data-lucide="briefcase-business" class="size-5"></i>
                </span>
            @endif

            <span class="min-w-0">
                <strong class="block truncate font-display text-lg">
                    {{ $siteSettings['name'] ?? config('app.name', 'JobPortal') }}
                </strong>
                <small class="block truncate text-[10px] text-slate-400">Applicant Portal</small>
            </span>
        </a>

        <button aria-label="Close navigation" @click="sidebarOpen = false" class="text-slate-400 lg:hidden">
            <i data-lucide="x" class="size-5"></i>
        </button>
    </div>

    <nav class="flex-1 overflow-y-auto px-4 py-6">
        @php
            $items = [
                ['route' => 'applicant.dashboard', 'icon' => 'layout-dashboard', 'label' => 'Dashboard'],
                ['route' => 'applicant.jobs.index', 'icon' => 'search', 'label' => 'Find Job', 'active' => ['applicant.jobs.index', 'jobs.show', 'applicant.jobs.apply.*']],
                ['route' => 'applicant.profile.edit', 'icon' => 'user-round', 'label' => 'Profile'],
                ['route' => 'applicant.resumes.index', 'icon' => 'file-user', 'label' => 'My Resume'],
                ['route' => 'applicant.skills.index', 'icon' => 'sparkles', 'label' => 'My Skills'],
                ['route' => 'applicant.jobs.recommended', 'icon' => 'badge-check', 'label' => 'Recommended Jobs'],
                ['route' => 'applicant.applications.index', 'icon' => 'file-check-2', 'label' => 'My Applications'],
                ['route' => 'messages.index', 'icon' => 'messages-square', 'label' => 'Messages'],
                ['route' => 'applicant.saved-jobs.index', 'icon' => 'bookmark', 'label' => 'Saved Jobs'],
                ['route' => 'seminars.index', 'icon' => 'calendar-search', 'label' => 'Browse Seminars', 'active' => ['seminars.index', 'seminars.show']],
                ['route' => 'applicant.seminars.index', 'icon' => 'calendar', 'label' => 'Seminars'],
                ['route' => 'applicant.settings.edit', 'icon' => 'settings', 'label' => 'Account Settings'],
            ];
        @endphp

        <p class="px-3 pb-3 text-[10px] font-extrabold uppercase tracking-[0.2em] text-slate-500">
            Main Menu
        </p>

        <div class="grid gap-1.5">
            @foreach ($items as $item)
                @php($active = request()->routeIs(...($item['active'] ?? [$item['route'] === 'messages.index' ? 'messages.*' : $item['route'], $item['route'].'.*'])))
                <a
                    href="{{ route($item['route']) }}"
                    @if ($active) aria-current="true" @endif
                    class="flex items-center gap-3 rounded-2xl px-4 py-3.5 text-sm font-semibold transition
                        {{ $active
                            ? 'bg-gradient-to-r from-brand-600 to-fuchsia-600 text-white shadow-lg shadow-brand-900/30'
                            : 'text-slate-300 hover:bg-white/10 hover:text-white' }}"
                >
                    <i data-lucide="{{ $item['icon'] }}" class="size-5"></i>
                    {{ $item['label'] }}
                </a>
            @endforeach
        </div>

        <div class="mt-8 rounded-3xl border border-white/10 bg-white/5 p-5">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-300">Profile Completion</span>
                <strong class="text-sm text-cyan-300">
                    {{ auth()->user()->applicantProfile?->profile_completion ?? 0 }}%
                </strong>
            </div>

            <div class="mt-3 h-2 overflow-hidden rounded-full bg-white/10">
                <div
                    class="h-full rounded-full bg-gradient-to-r from-cyan-400 to-brand-500"
                    style="width: {{ auth()->user()->applicantProfile?->profile_completion ?? 0 }}%"
                ></div>
            </div>

            <a
                href="{{ route('applicant.profile.edit') }}"
                class="mt-4 inline-flex items-center gap-2 text-xs font-bold text-cyan-300"
            >
                Complete Profile
                <i data-lucide="arrow-right" class="size-3.5"></i>
            </a>
        </div>
    </nav>

    <div class="shrink-0 border-t border-white/10 p-4">
<form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="flex w-full items-center gap-3 rounded-2xl px-4 py-3 text-sm font-semibold text-rose-300 hover:bg-rose-500/10 hover:text-rose-200">
                <i data-lucide="log-out" class="size-5"></i>
                Logout
            </button>
        </form>
    </div>
</aside>

<div
    x-cloak
    x-show="sidebarOpen"
    x-transition.opacity
    @click="sidebarOpen = false"
    class="fixed inset-0 z-40 bg-slate-950/60 backdrop-blur-sm lg:hidden"
></div>
