<footer class="bg-navy-950 text-white">
    <div class="mx-auto grid max-w-7xl gap-10 px-5 py-16 sm:grid-cols-2 lg:grid-cols-6 lg:px-8">
        <div class="sm:col-span-2">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <span class="grid size-11 place-items-center rounded-2xl bg-gradient-to-br from-emerald-400 via-cyan-500 to-blue-600">
                    <i data-lucide="briefcase-business" class="size-5"></i>
                </span>
                <span>
                    <strong class="block font-display text-xl">OSY_SkiMat</strong>
                    <small class="text-[10px] text-slate-400">Find Opportunities. Build Futures.</small>
                </span>
            </a>

            <p class="mt-5 max-w-sm text-sm leading-7 text-slate-400">
                Connecting talented people with meaningful opportunities and helping employers build stronger teams.
            </p>

            <div class="mt-6 flex gap-3">
                @foreach (['facebook', 'twitter', 'linkedin', 'instagram'] as $icon)
                    <a href="#" class="grid size-10 place-items-center rounded-full bg-white/5 text-slate-300 transition hover:bg-brand-600 hover:text-white">
                        <i data-lucide="{{ $icon }}" class="size-4"></i>
                    </a>
                @endforeach
            </div>
        </div>

        @php
            $columns = [
                'For Job Seekers' => ['Browse Jobs', 'Career Advice', 'Resume Builder', 'Job Alerts', 'Salary Guide'],
                'For Employers' => ['Post a Job', 'Browse Candidates', 'Employer Resources'],
                'Company' => ['About Us', 'Our Blog', 'Careers', 'Contact Us', 'Press Center'],
                'Support' => ['Help Center', 'Terms of Service', 'Privacy Policy', 'Cookie Policy', 'Sitemap'],
            ];
        @endphp

        @foreach ($columns as $title => $links)
            <div>
                <h3 class="mb-4 text-sm font-bold">{{ $title }}</h3>
                <div class="grid gap-3">
                    @foreach ($links as $link)
                        <a href="#" class="text-sm text-slate-400 transition hover:text-white">{{ $link }}</a>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>

    <div class="border-t border-white/10">
        <div class="mx-auto flex max-w-7xl flex-col gap-3 px-5 py-6 text-xs text-slate-500 sm:flex-row sm:items-center sm:justify-between lg:px-8">
            <p>© {{ date('Y') }} OSY_SkiMat. All rights reserved.</p>
            <p>Built for applicants, employers, and administrators.</p>
        </div>
    </div>
</footer>
