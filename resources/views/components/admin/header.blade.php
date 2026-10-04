<header class="sticky top-0 z-30 flex h-20 items-center justify-between border-b border-slate-200 bg-white/95 px-5 backdrop-blur sm:px-7 lg:px-10">
    <div class="flex items-center gap-4">
        <button aria-label="Open navigation" @click="sidebarOpen=true" class="grid size-11 place-items-center rounded-2xl border border-slate-200 lg:hidden"><i data-lucide="menu" class="size-5"></i></button>
        <div><p class="text-xs text-slate-400">{{ now()->format('l, F d') }}</p><h1 class="font-display text-lg font-extrabold">@yield('page_title','Admin Portal')</h1></div>
    </div>
    <div class="flex items-center gap-3">
        <x-portal-notifications />
        <a href="{{ route('admin.jobs.index',['approval_status'=>'pending']) }}" class="hidden min-h-11 items-center gap-2 rounded-xl bg-amber-50 px-4 text-sm font-bold text-amber-700 sm:inline-flex"><i data-lucide="clock-3" class="size-4"></i>Pending Reviews</a>
        <a href="{{ route('admin.profile.edit') }}" class="flex items-center gap-3 rounded-2xl border border-slate-200 bg-white p-2 pr-3">
            <span class="grid size-9 place-items-center overflow-hidden rounded-xl bg-brand-50 font-bold text-brand-700">@if(auth()->user()->avatar)<img src="{{ asset('storage/'.auth()->user()->avatar) }}" class="h-full w-full object-cover">@else{{ strtoupper(substr(auth()->user()->first_name,0,1)) }}@endif</span>
            <span class="hidden text-left md:block"><strong class="block text-xs">{{ auth()->user()->full_name }}</strong><small class="text-[10px] text-slate-400">Administrator</small></span>
        </a>
    </div>
</header>
