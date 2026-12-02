<footer class="bg-navy-950 text-white">
    <div class="mx-auto grid max-w-7xl gap-10 px-5 py-14 md:grid-cols-2 lg:grid-cols-4 lg:px-8">
        <div>
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                @if(!empty($siteSettings['logo']))
                    <img src="{{ asset('storage/'.$siteSettings['logo']) }}" class="size-11 rounded-xl object-contain" alt="{{ $siteSettings['name'] ?? 'Site' }}">
                @else
                    <span class="grid size-11 place-items-center rounded-xl bg-brand-600"><i data-lucide="briefcase-business" class="size-5"></i></span>
                @endif
                <span><strong class="block font-display text-xl">{{ $siteSettings['name'] ?? 'JobPortal' }}</strong><small class="text-slate-400">{{ $siteSettings['tagline'] ?? '' }}</small></span>
            </a>
            <p class="mt-5 text-sm leading-7 text-slate-400">{{ $siteSettings['description'] ?? '' }}</p>
            <div class="mt-6 flex gap-3">
                @foreach(['facebook_url'=>'facebook','x_url'=>'twitter','linkedin_url'=>'linkedin','instagram_url'=>'instagram','youtube_url'=>'youtube'] as $key => $icon)
                    @if(!empty($siteSettings[$key]))<a href="{{ $siteSettings[$key] }}" target="_blank" rel="noopener noreferrer" class="grid size-10 place-items-center rounded-full bg-white/5 text-slate-300 hover:bg-brand-600 hover:text-white"><i data-lucide="{{ $icon }}" class="size-4"></i></a>@endif
                @endforeach
            </div>
        </div>
        <div><h3 class="mb-4 text-sm font-bold">For Job Seekers</h3><div class="grid gap-3 text-sm text-slate-400"><a href="{{ route('jobs.index') }}">Browse Jobs</a><a href="{{ route('categories.index') }}">Categories</a><a href="{{ route('seminars.index') }}">Seminars</a><a href="{{ route('resources.resume-guide') }}">Resume Guide</a></div></div>
        <div><h3 class="mb-4 text-sm font-bold">For Employers</h3><div class="grid gap-3 text-sm text-slate-400"><a href="{{ route('companies.index') }}">Companies</a>@auth @if(auth()->user()->isEmployer())<x-employer.post-job-link>Post a Job</x-employer.post-job-link><a href="{{ route('employer.talents.index') }}">Browse Candidates</a>@endif @endauth</div></div>
        <div><h3 class="mb-4 text-sm font-bold">Contact</h3><div class="grid gap-3 text-sm text-slate-400">@if(!empty($siteSettings['contact_email']))<a href="mailto:{{ $siteSettings['contact_email'] }}">{{ $siteSettings['contact_email'] }}</a>@endif @if(!empty($siteSettings['support_email']))<a href="mailto:{{ $siteSettings['support_email'] }}">{{ $siteSettings['support_email'] }}</a>@endif @if(!empty($siteSettings['contact_phone']))<span>{{ $siteSettings['contact_phone'] }}</span>@endif @if(!empty($siteSettings['office_address']))<span>{{ $siteSettings['office_address'] }}</span>@endif @if(!empty($siteSettings['office_hours']))<span>{{ $siteSettings['office_hours'] }}</span>@endif</div></div>
    </div>
    <div class="border-t border-white/10"><div class="mx-auto flex max-w-7xl flex-col gap-3 px-5 py-6 text-xs text-slate-500 sm:flex-row sm:justify-between lg:px-8"><p>© {{ date('Y') }} {{ $siteSettings['name'] ?? 'JobPortal' }}. All rights reserved. v2</p><p>Built for applicants, employers, and administrators.</p></div></div>
</footer>
