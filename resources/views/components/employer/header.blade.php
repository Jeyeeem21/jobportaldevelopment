<header class="sticky top-0 z-30 flex h-20 items-center justify-between border-b border-slate-200 bg-white/95 px-5 backdrop-blur sm:px-7 lg:px-10">
    <div class="flex items-center gap-4">
        <button aria-label="Open navigation" @click="sidebarOpen = true" class="grid size-11 place-items-center rounded-2xl border border-slate-200 bg-white text-slate-600 shadow-sm lg:hidden">
            <i data-lucide="menu" class="size-5"></i>
        </button>

        <div>
            <p class="text-xs font-semibold text-slate-400">{{ now()->format('l, F d') }}</p>
            <h1 class="font-display text-lg font-extrabold">@yield('page_title', 'Employer Portal')</h1>
        </div>
    </div>

    <div class="flex items-center gap-3">
        <x-portal-notifications />
        @if (auth()->user()->employerProfile?->company)
            <a href="{{ route('employer.jobs.create') }}" class="hidden min-h-11 items-center gap-2 rounded-xl bg-gradient-to-r from-brand-600 to-fuchsia-600 px-4 text-sm font-bold text-white shadow-lg sm:inline-flex">
                <i data-lucide="plus" class="size-4"></i>
                Post a Job
            </a>
        @endif

        <div x-data="{ open: false }" class="relative">
            <button @click="open = !open" class="flex items-center gap-3 rounded-2xl border border-slate-200 bg-white p-2 pr-3 shadow-sm">
                <span class="grid size-9 place-items-center overflow-hidden rounded-xl bg-gradient-to-br from-brand-100 to-fuchsia-100 font-display text-sm font-extrabold text-brand-700">
                    @if (auth()->user()->avatar)
                        <img src="{{ asset('storage/'.auth()->user()->avatar) }}" alt="{{ auth()->user()->full_name }}" class="h-full w-full object-cover">
                    @else
                        {{ strtoupper(substr(auth()->user()->first_name, 0, 1).substr(auth()->user()->last_name, 0, 1)) }}
                    @endif
                </span>

                <span class="hidden text-left md:block">
                    <strong class="block max-w-36 truncate text-xs">{{ auth()->user()->full_name }}</strong>
                    <small class="block max-w-36 truncate text-[10px] text-slate-400">
                        {{ auth()->user()->employerProfile?->company?->name ?? 'No company yet' }}
                    </small>
                </span>

                <i data-lucide="chevron-down" class="hidden size-4 text-slate-400 md:block"></i>
            </button>

            <div
                x-cloak
                x-show="open"
                @click.outside="open = false"
                x-transition
                class="absolute right-0 top-14 w-56 overflow-hidden rounded-2xl border border-slate-200 bg-white p-2 shadow-2xl"
            >
                <a href="{{ route('employer.profile.edit') }}" class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-semibold text-slate-600 hover:bg-slate-100">
                    <i data-lucide="user-round" class="size-4"></i>
                    My Profile
                </a>
                <a href="{{ route('employer.company.edit') }}" class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-semibold text-slate-600 hover:bg-slate-100">
                    <i data-lucide="building-2" class="size-4"></i>
                    Company Profile
                </a>
                <a href="{{ route('employer.settings.edit') }}" class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-semibold text-slate-600 hover:bg-slate-100">
                    <i data-lucide="settings" class="size-4"></i>
                    Settings
                </a>
                <div class="my-1 border-t border-slate-100"></div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="flex w-full items-center gap-3 rounded-xl px-3 py-3 text-sm font-semibold text-rose-600 hover:bg-rose-50">
                        <i data-lucide="log-out" class="size-4"></i>
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>
