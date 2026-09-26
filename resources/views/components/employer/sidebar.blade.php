<aside
    class="fixed inset-y-0 left-0 z-50 flex w-[280px] -translate-x-full flex-col bg-navy-950 text-white shadow-2xl transition-transform duration-300 lg:sticky lg:top-0 lg:h-screen lg:translate-x-0"
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
>
    <div class="flex h-20 shrink-0 items-center justify-between border-b border-white/10 px-6">
        <a href="{{ route('employer.dashboard') }}" class="flex min-w-0 items-center gap-3">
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
                <small class="block truncate text-[10px] text-slate-400">Employer Portal</small>
            </span>
        </a>

        <button @click="sidebarOpen = false" class="text-slate-400 lg:hidden">
            <i data-lucide="x" class="size-5"></i>
        </button>
    </div>

    <nav class="flex-1 overflow-y-auto px-4 py-6">
        @php
            $items = [
                ['route' => 'employer.dashboard', 'pattern' => 'employer.dashboard', 'icon' => 'layout-dashboard', 'label' => 'Dashboard'],
                ['route' => 'employer.company.edit', 'pattern' => 'employer.company.*', 'icon' => 'building-2', 'label' => 'Company Profile'],
                ['route' => 'employer.jobs.index', 'pattern' => 'employer.jobs.*', 'icon' => 'briefcase-business', 'label' => 'Job Posts'],
                ['route' => 'employer.applicants.index', 'pattern' => 'employer.applicants.*', 'icon' => 'users-round', 'label' => 'Applicants'],
                ['route' => 'employer.talents.index', 'pattern' => 'employer.talents.*', 'icon' => 'search', 'label' => 'Talent Search'],
                ['route' => 'employer.profile.edit', 'pattern' => 'employer.profile.*', 'icon' => 'user-round', 'label' => 'My Profile'],
                ['route' => 'employer.settings.edit', 'pattern' => 'employer.settings.*', 'icon' => 'settings', 'label' => 'Account Settings'],
            ];
        @endphp

        <p class="px-3 pb-3 text-[10px] font-extrabold uppercase tracking-[0.2em] text-slate-500">Main Menu</p>

        <div class="grid gap-1.5">
            @foreach ($items as $item)
                <a
                    href="{{ route($item['route']) }}"
                    class="flex items-center gap-3 rounded-2xl px-4 py-3.5 text-sm font-semibold transition
                        {{ request()->routeIs($item['pattern'])
                            ? 'bg-gradient-to-r from-brand-600 to-fuchsia-600 text-white shadow-lg shadow-brand-900/30'
                            : 'text-slate-300 hover:bg-white/10 hover:text-white' }}"
                >
                    <i data-lucide="{{ $item['icon'] }}" class="size-5"></i>
                    {{ $item['label'] }}
                </a>
            @endforeach
        </div>

        @if (! auth()->user()->employerProfile?->company)
            <div class="mt-8 rounded-3xl border border-amber-400/20 bg-amber-400/10 p-5">
                <i data-lucide="triangle-alert" class="size-6 text-amber-300"></i>
                <h3 class="mt-3 text-sm font-bold">Complete company profile</h3>
                <p class="mt-2 text-xs leading-5 text-slate-300">Create your company profile before posting jobs.</p>
                <a href="{{ route('employer.company.edit') }}" class="mt-4 inline-flex items-center gap-2 text-xs font-bold text-amber-300">
                    Set Up Company
                    <i data-lucide="arrow-right" class="size-3.5"></i>
                </a>
            </div>
        @endif
    </nav>

    <div class="shrink-0 border-t border-white/10 p-4">
        <a href="{{ route('home') }}" class="mb-2 flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-semibold text-slate-300 hover:bg-white/10 hover:text-white">
            <i data-lucide="globe-2" class="size-5"></i>
            Public Website
        </a>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="flex w-full items-center gap-3 rounded-2xl px-4 py-3 text-sm font-semibold text-rose-300 hover:bg-rose-500/10">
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
