<aside
    data-portal-role="admin"
    class="fixed inset-y-0 left-0 z-50 flex w-[290px] -translate-x-full flex-col bg-navy-950 text-white shadow-2xl transition-transform duration-300 lg:sticky lg:top-0 lg:h-screen lg:translate-x-0"
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
>
    <div class="flex h-20 shrink-0 items-center justify-between border-b border-white/10 px-6">
        <a href="{{ route('admin.dashboard') }}" class="flex min-w-0 items-center gap-3">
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
                    <i data-lucide="shield-check" class="size-5"></i>
                </span>
            @endif

            <span class="min-w-0">
                <strong class="block truncate font-display text-lg">
                    {{ $siteSettings['name'] ?? config('app.name', 'JobPortal') }}
                </strong>
                <small class="block truncate text-[10px] text-slate-400">Administration</small>
            </span>
        </a>

        <button aria-label="Close navigation" @click="sidebarOpen = false" class="text-slate-400 lg:hidden">
            <i data-lucide="x" class="size-5"></i>
        </button>
    </div>

    <nav class="flex-1 overflow-y-auto px-4 py-6">
        @php
            $managementItems = [
                ['admin.dashboard', 'admin.dashboard', 'layout-dashboard', 'Dashboard'],
                ['admin.users.index', 'admin.users.*', 'users-round', 'Users'],
                ['admin.companies.index', 'admin.companies.*', 'building-2', 'Companies'],
                ['admin.applications.index', 'admin.applications.*', 'file-check-2', 'Applications'],
                ['messages.index', 'messages.*', 'messages-square', 'Messages'],
                ['admin.seminars.index', 'admin.seminars.*', 'calendar', 'Seminars'],
                ['admin.talents.index', 'admin.talents.*', 'users-round', 'Talent Search'],
            ];

            $lookupItems = [
                ['job-categories', 'layers-3', 'Job Categories'],
                ['skills', 'list-checks', 'Skills'],
                ['job-types', 'clock-3', 'Job Types'],
                ['work-setups', 'laptop', 'Work Setups'],
                ['experience-levels', 'badge-check', 'Experience Levels'],
                ['education-levels', 'graduation-cap', 'Education Levels'],
                ['educations', 'book-open', 'Educations'],
            ];

            $settingItems = [
                ['general', 'settings-2', 'General'],
                ['homepage', 'panels-top-left', 'Homepage'],
                ['contact', 'contact-round', 'Contact'],
                ['email', 'mail', 'Email'],
                ['seo', 'search-check', 'SEO'],
                ['social', 'share-2', 'Social'],
                ['recruitment', 'workflow', 'Recruitment'],
                ['security', 'shield', 'Security'],
                ['maintenance', 'construction', 'Maintenance'],
                ['legal', 'file-text', 'Terms & Privacy'],
            ];
        @endphp

        <p class="px-3 pb-3 text-[10px] font-extrabold uppercase tracking-[0.2em] text-slate-500">
            Management
        </p>

        <div class="grid gap-1.5">
            @foreach ($managementItems as [$route, $pattern, $icon, $label])
                <a
                    href="{{ route($route) }}"
                    class="flex items-center gap-3 rounded-2xl px-4 py-3.5 text-sm font-semibold transition
                        {{ request()->routeIs($pattern)
                            ? 'bg-gradient-to-r from-brand-600 to-fuchsia-600 text-white shadow-lg shadow-brand-900/30'
                            : 'text-slate-300 hover:bg-white/10 hover:text-white' }}"
                >
                    <i data-lucide="{{ $icon }}" class="size-5"></i>
                    {{ $label }}
                </a>
            @endforeach
        </div>



        {{-- Community Impact Reports --}}
        <div x-data="{ open: {{ request()->routeIs('admin.reports.*') ? 'true' : 'false' }} }" class="mt-2">
            <button type="button" @click="open = !open"
                class="flex w-full items-center justify-between rounded-2xl px-4 py-3.5 text-sm font-semibold transition {{ request()->routeIs('admin.reports.*') ? 'bg-gradient-to-r from-brand-600 to-fuchsia-600 text-white shadow-lg shadow-brand-900/30' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                <span class="flex items-center gap-3"><i data-lucide="chart-no-axes-combined" class="size-5"></i>Reports</span>
                <i data-lucide="chevron-down" class="size-4 transition-transform" :class="open ? 'rotate-180' : ''"></i>
            </button>
            <div x-show="open" x-collapse class="mt-1 grid gap-1 pl-3">
                @foreach ([
                    ['admin.reports.index','admin.reports.index','layout-dashboard','Impact Summary'],
                    ['admin.reports.companies','admin.reports.companies','building-2','Companies'],
                    ['admin.reports.youth','admin.reports.youth','users-round','Youth Employment'],
                    ['admin.reports.jobs','admin.reports.jobs','briefcase-business','Jobs & Applications'],
                    ['admin.reports.seminars','admin.reports.seminars','presentation','Seminars'],
                ] as [$route,$pattern,$icon,$label])
                    <a href="{{ route($route) }}" class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-semibold transition {{ request()->routeIs($pattern) ? 'bg-white/10 text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                        <i data-lucide="{{ $icon }}" class="size-4"></i>{{ $label }}
                    </a>
                @endforeach
            </div>
        </div>

        {{-- Job Management --}}
        <div
            x-data="{ open: {{ request()->routeIs('admin.jobs.*') ? 'true' : 'false' }} }"
            class="mt-2"
        >
            <button
                type="button"
                @click="open = !open"
                class="flex w-full items-center justify-between rounded-2xl px-4 py-3.5 text-sm font-semibold transition
                    {{ request()->routeIs('admin.jobs.*')
                        ? 'bg-gradient-to-r from-brand-600 to-fuchsia-600 text-white shadow-lg shadow-brand-900/30'
                        : 'text-slate-300 hover:bg-white/10 hover:text-white' }}"
            >
                <span class="flex items-center gap-3">
                    <i data-lucide="briefcase-business" class="size-5"></i>
                    Job Management
                </span>

                <i
                    data-lucide="chevron-down"
                    class="size-4 transition-transform"
                    :class="open ? 'rotate-180' : ''"
                ></i>
            </button>

            <div
                x-show="open"
                x-collapse
                class="mt-1 grid gap-1 pl-3"
            >
                <a
                    href="{{ route('admin.jobs.index') }}"
                    class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-semibold transition
                        {{ request()->routeIs('admin.jobs.index', 'admin.jobs.show', 'admin.jobs.edit')
                            ? 'bg-white/10 text-white'
                            : 'text-slate-300 hover:bg-white/10 hover:text-white' }}"
                >
                    <i data-lucide="list" class="size-4"></i>
                    All Job Posts
                </a>

                <a
                    href="{{ route('admin.jobs.create') }}"
                    class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-semibold transition
                        {{ request()->routeIs('admin.jobs.create')
                            ? 'bg-white/10 text-white'
                            : 'text-slate-300 hover:bg-white/10 hover:text-white' }}"
                >
                    <i data-lucide="circle-plus" class="size-4"></i>
                    Add Job Listing
                </a>
            </div>
        </div>

        <div
            x-data="{ open: {{ request()->routeIs('admin.lookups.*') ? 'true' : 'false' }} }"
            class="mt-7"
        >
            <button
                type="button"
                @click="open = !open"
                class="flex w-full items-center justify-between px-3 pb-3 text-[10px] font-extrabold uppercase tracking-[0.2em] text-slate-500"
            >
                Lookup Settings

                <i
                    data-lucide="chevron-down"
                    class="size-4 transition-transform"
                    :class="open ? 'rotate-180' : ''"
                ></i>
            </button>

            <div x-show="open" x-collapse class="grid gap-1">
                @foreach ($lookupItems as [$type, $icon, $label])
                    <a
                        href="{{ route('admin.lookups.index', $type) }}"
                        class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-semibold transition
                            {{ request()->routeIs('admin.lookups.*') && request()->route('type') === $type
                                ? 'bg-white/10 text-white'
                                : 'text-slate-300 hover:bg-white/10 hover:text-white' }}"
                    >
                        <i data-lucide="{{ $icon }}" class="size-4"></i>
                        {{ $label }}
                    </a>
                @endforeach
            </div>
        </div>

        <div
            x-data="{ open: {{ request()->routeIs('admin.settings.*') ? 'true' : 'false' }} }"
            class="mt-7"
        >
            <button
                type="button"
                @click="open = !open"
                class="flex w-full items-center justify-between px-3 pb-3 text-[10px] font-extrabold uppercase tracking-[0.2em] text-slate-500"
            >
                Site Settings

                <i
                    data-lucide="chevron-down"
                    class="size-4 transition-transform"
                    :class="open ? 'rotate-180' : ''"
                ></i>
            </button>

            <div x-show="open" x-collapse class="grid gap-1">
                @foreach ($settingItems as [$group, $icon, $label])
                    <a
                        href="{{ route('admin.settings.edit', $group) }}"
                        class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-semibold transition
                            {{ request()->routeIs('admin.settings.*') && request()->route('group') === $group
                                ? 'bg-white/10 text-white'
                                : 'text-slate-300 hover:bg-white/10 hover:text-white' }}"
                    >
                        <i data-lucide="{{ $icon }}" class="size-4"></i>
                        {{ $label }}
                    </a>
                @endforeach
            </div>
        </div>

        <p class="mt-7 px-3 pb-3 text-[10px] font-extrabold uppercase tracking-[0.2em] text-slate-500">
            System
        </p>

        <div class="grid gap-1.5">
            <a
                href="{{ route('admin.activities.index') }}"
                class="flex items-center gap-3 rounded-2xl px-4 py-3.5 text-sm font-semibold text-slate-300 hover:bg-white/10 hover:text-white"
            >
                <i data-lucide="history" class="size-5"></i>
                Activity Logs
            </a>

            <a
                href="{{ route('admin.profile.edit') }}"
                class="flex items-center gap-3 rounded-2xl px-4 py-3.5 text-sm font-semibold text-slate-300 hover:bg-white/10 hover:text-white"
            >
                <i data-lucide="user-cog" class="size-5"></i>
                Admin Profile
            </a>
        </div>
    </nav>

    <div class="shrink-0 border-t border-white/10 p-4">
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
