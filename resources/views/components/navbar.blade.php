<header x-data="{ mobileOpen: false, jobsOpen: false, resourcesOpen: false }"
    class="sticky top-0 z-50 border-b border-white/10 bg-navy-950/95 text-white backdrop-blur-xl">
    <div class="mx-auto flex h-20 max-w-7xl items-center justify-between px-5 lg:px-8">
        <a href="{{ route('home') }}" class="flex items-center gap-3">
            @if (!empty($siteSettings['logo']))
                <img src="{{ asset('storage/' . $siteSettings['logo']) }}" alt="{{ $siteSettings['name'] ?? 'Site' }}"
                    class="size-11 rounded-2xl object-contain">
            @else
                <span
                    class="grid size-11 place-items-center rounded-2xl bg-gradient-to-br from-emerald-400 via-cyan-500 to-blue-600 shadow-lg shadow-blue-900/30"><i
                        data-lucide="briefcase-business" class="size-5"></i></span>
            @endif

            <span class="min-w-0">
                <strong
                    class="block max-w-40 truncate font-display text-xl leading-tight sm:max-w-56">{{ $siteSettings['name'] ?? 'JobPortal' }}</strong>
                <small
                    class="block max-w-40 truncate text-[10px] tracking-wide text-slate-400 sm:max-w-56">{{ $siteSettings['tagline'] ?? '' }}</small>
            </span>
        </a>

        <nav class="hidden items-center gap-8 lg:flex">
            <div class="relative">
                <button @click="jobsOpen = !jobsOpen; resourcesOpen = false"
                    class="flex items-center gap-1.5 text-sm font-semibold transition
                        {{ request()->routeIs('jobs.*') ? 'text-white' : 'text-slate-300 hover:text-white' }}">
                    Find Jobs
                    <i data-lucide="chevron-down" class="size-4"></i>
                </button>

                <div x-cloak x-show="jobsOpen" @click.outside="jobsOpen = false" x-transition
                    class="absolute left-0 top-10 w-60 overflow-hidden rounded-2xl border border-white/10 bg-navy-900 p-2 shadow-2xl">
                    <a href="{{ route('jobs.featured') }}"
                        class="block rounded-xl px-4 py-3 text-sm font-semibold text-slate-300 hover:bg-white/10 hover:text-white">
                        Featured Jobs
                    </a>

                    <a href="{{ route('categories.index') }}"
                        class="block rounded-xl px-4 py-3 text-sm font-semibold text-slate-300 hover:bg-white/10 hover:text-white">
                        Browse Categories
                    </a>

                    <a href="{{ route('jobs.remote') }}"
                        class="block rounded-xl px-4 py-3 text-sm font-semibold text-slate-300 hover:bg-white/10 hover:text-white">
                        Remote Jobs
                    </a>

                    <div class="my-1 border-t border-white/10"></div>

                    <a href="{{ route('jobs.index') }}"
                        class="block rounded-xl px-4 py-3 text-sm font-semibold text-cyan-300 hover:bg-white/10 hover:text-cyan-200">
                        View All Jobs
                    </a>
                </div>
            </div>

            <a href="{{ route('companies.index') }}"
                class="text-sm font-semibold transition
                    {{ request()->routeIs('companies.*') ? 'text-white' : 'text-slate-300 hover:text-white' }}">
                Companies
            </a>

            <a href="{{ route('categories.index') }}"
                class="text-sm font-semibold transition
                    {{ request()->routeIs('categories.*') ? 'text-white' : 'text-slate-300 hover:text-white' }}">
                Categories
            </a>

            <div class="relative">
                <button @click="resourcesOpen = !resourcesOpen; jobsOpen = false"
                    class="flex items-center gap-1.5 text-sm font-semibold transition
                        {{ request()->routeIs('resources.*') ? 'text-white' : 'text-slate-300 hover:text-white' }}">
                    Resources
                    <i data-lucide="chevron-down" class="size-4"></i>
                </button>

                <div x-cloak x-show="resourcesOpen" @click.outside="resourcesOpen = false" x-transition
                    class="absolute left-0 top-10 w-60 overflow-hidden rounded-2xl border border-white/10 bg-navy-900 p-2 shadow-2xl">
                    <a href="{{ route('resources.index') }}"
                        class="block rounded-xl px-4 py-3 text-sm font-semibold transition
                            {{ request()->routeIs('resources.index') ? 'bg-white/10 text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                        Career Resources
                    </a>

                    <a href="{{ route('resources.resume-guide') }}"
                        class="block rounded-xl px-4 py-3 text-sm font-semibold transition
                            {{ request()->routeIs('resources.resume-guide') ? 'bg-white/10 text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                        Resume Guide
                    </a>

                    <a href="{{ route('resources.interview-tips') }}"
                        class="block rounded-xl px-4 py-3 text-sm font-semibold transition
                            {{ request()->routeIs('resources.interview-tips') ? 'bg-white/10 text-white' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                        Interview Tips
                    </a>
                </div>

            </div>
            <a href="{{ route('seminars.index') }}"
                class="text-sm font-semibold transition
                    {{ request()->routeIs('seminars.*') ? 'text-white' : 'text-slate-300 hover:text-white' }}">
                Seminars
            </a>
        </nav>

        <div class="hidden items-center gap-3 sm:flex">
            @auth
                <a href="{{ route('dashboard') }}"
                    class="rounded-xl border border-slate-600 px-5 py-2.5 text-sm font-bold text-white transition hover:border-slate-400 hover:bg-white/5">
                    Dashboard
                </a>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="rounded-xl bg-gradient-to-r from-brand-600 to-fuchsia-600 px-5 py-2.5 text-sm font-bold text-white shadow-lg shadow-brand-900/30 transition hover:-translate-y-0.5">
                        Logout
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}"
                    class="rounded-xl border border-slate-600 px-5 py-2.5 text-sm font-bold text-white transition hover:border-slate-400 hover:bg-white/5">
                    Login
                </a>

                @if (\App\Models\SiteSetting::getValue('registration_enabled', true))
                    <a href="{{ route('register') }}"
                        class="rounded-xl bg-gradient-to-r from-brand-600 to-fuchsia-600 px-5 py-2.5 text-sm font-bold text-white shadow-lg shadow-brand-900/30 transition hover:-translate-y-0.5">
                        Register
                    </a>
                @endif
            @endauth
        </div>

        <button @click="mobileOpen = !mobileOpen"
            class="grid size-10 place-items-center rounded-xl border border-white/10 lg:hidden"
            aria-label="Toggle navigation">
            <i data-lucide="menu" class="size-5"></i>
        </button>
    </div>

    <div x-cloak x-show="mobileOpen" x-transition
        class="max-h-[calc(100vh-5rem)] overflow-y-auto border-t border-white/10 bg-navy-950 px-5 pb-5 lg:hidden">
        <nav class="grid gap-1 py-4">
            <a href="{{ route('seminars.index') }}" class="rounded-xl px-4 py-3 text-sm font-semibold text-slate-300 hover:bg-white/10 hover:text-white">Seminars</a>
            <a href="{{ route('jobs.index') }}"
                class="rounded-xl px-4 py-3 text-sm font-semibold text-slate-300 hover:bg-white/10 hover:text-white">
                Find Jobs
            </a>

            <a href="{{ route('companies.index') }}"
                class="rounded-xl px-4 py-3 text-sm font-semibold text-slate-300 hover:bg-white/10 hover:text-white">
                Companies
            </a>

            <a href="{{ route('categories.index') }}"
                class="rounded-xl px-4 py-3 text-sm font-semibold text-slate-300 hover:bg-white/10 hover:text-white">
                Categories
            </a>

            <div class="mt-2 border-t border-white/10 pt-2">
                <p class="px-4 py-2 text-xs font-extrabold uppercase tracking-wider text-slate-500">
                    Resources
                </p>

                <a href="{{ route('resources.index') }}"
                    class="block rounded-xl px-4 py-3 text-sm font-semibold text-slate-300 hover:bg-white/10 hover:text-white">
                    Career Resources
                </a>

                <a href="{{ route('resources.resume-guide') }}"
                    class="block rounded-xl px-4 py-3 text-sm font-semibold text-slate-300 hover:bg-white/10 hover:text-white">
                    Resume Guide
                </a>

                <a href="{{ route('resources.interview-tips') }}"
                    class="block rounded-xl px-4 py-3 text-sm font-semibold text-slate-300 hover:bg-white/10 hover:text-white">
                    Interview Tips
                </a>
            </div>
        </nav>

        <div class="grid grid-cols-2 gap-3 sm:hidden">
            @auth
                <a href="{{ route('dashboard') }}"
                    class="rounded-xl border border-slate-600 px-4 py-3 text-center text-sm font-bold text-white">
                    Dashboard
                </a>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button
                        class="w-full rounded-xl bg-gradient-to-r from-brand-600 to-fuchsia-600 px-4 py-3 text-sm font-bold text-white">
                        Logout
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}"
                    class="rounded-xl border border-slate-600 px-4 py-3 text-center text-sm font-bold text-white">
                    Login
                </a>

                @if (\App\Models\SiteSetting::getValue('registration_enabled', true))
                <a href="{{ route('register') }}"
                    class="rounded-xl bg-gradient-to-r from-brand-600 to-fuchsia-600 px-4 py-3 text-center text-sm font-bold text-white">
                    Register
                </a>
                @endif
            @endauth
        </div>
    </div>
</header>
