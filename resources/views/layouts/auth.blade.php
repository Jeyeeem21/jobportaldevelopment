<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="@yield('meta_description', 'Access your '.($siteSettings['name'] ?? 'JobPortal').' account.')">
    <title>@yield('title', 'Account') — {{ $siteSettings['name'] ?? config('app.name', 'JobPortal') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

    <script src="https://unpkg.com/lucide@latest"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @if(!empty($siteSettings['favicon']))
        <link rel="icon" href="{{ asset('storage/'.$siteSettings['favicon']) }}">
    @endif
</head>
<body class="h-screen overflow-hidden bg-navy-950 font-sans text-slate-900 antialiased">
    <div class="grid h-screen overflow-hidden lg:grid-cols-[1.05fr_.95fr]">

        {{-- Fixed left panel --}}
        <section
            class="relative hidden h-screen overflow-hidden bg-gradient-to-br from-navy-950 via-[#082252] to-[#35107e] p-10 text-white lg:flex lg:flex-col xl:p-12"
        >
            <div class="absolute -left-24 bottom-0 size-80 rounded-full bg-blue-500/20 blur-3xl"></div>
            <div class="absolute -right-20 top-20 size-96 rounded-full bg-fuchsia-500/20 blur-3xl"></div>

            <div
                class="absolute inset-0 opacity-15"
                style="background-image: radial-gradient(circle at 1px 1px, white 1px, transparent 0); background-size: 30px 30px;"
            ></div>

            <a href="{{ route('home') }}" class="relative z-10 flex shrink-0 items-center gap-3">
                <span class="grid size-12 place-items-center rounded-2xl bg-gradient-to-br from-emerald-400 via-cyan-500 to-blue-600 shadow-xl">
                    @if(!empty($siteSettings['logo']))
                        <img src="{{ asset('storage/'.$siteSettings['logo']) }}" alt="{{ $siteSettings['name'] }}" class="h-full w-full rounded-2xl object-contain">
                    @else
                    <i data-lucide="briefcase-business" class="size-6"></i>
                    @endif
                </span>

                <span>
                    <strong class="block font-display text-2xl">{{ $siteSettings['name'] ?? 'JobPortal' }}</strong>
                    <small class="text-xs text-slate-300">
                        {{ $siteSettings['tagline'] ?? '' }}
                    </small>
                </span>
            </a>

            <div class="relative z-10 my-auto max-w-xl py-8">
                <span class="inline-flex rounded-full border border-white/15 bg-white/10 px-4 py-2 text-xs font-extrabold uppercase tracking-[0.18em] text-cyan-200 backdrop-blur">
                    Your Career Starts Here
                </span>

                <h1 class="mt-6 font-display text-4xl font-extrabold leading-tight tracking-[-0.04em] xl:text-6xl">
                    Connect with opportunities that move you forward.
                </h1>

                <p class="mt-6 max-w-lg text-base leading-8 text-slate-300 xl:text-lg">
                    Create your profile, discover the right jobs, and connect with employers looking for talent like you.
                </p>

                <div class="mt-8 grid gap-4 xl:mt-10 xl:grid-cols-3">
                    @foreach ([
                        ['briefcase', number_format($authStats['jobs']), 'Open Jobs'],
                        ['building-2', number_format($authStats['employers']), 'Employers'],
                        ['badge-check', number_format($authStats['hires']), 'Successful Hires'],
                    ] as $stat)
                        <div class="rounded-2xl border border-white/10 bg-white/10 p-4 backdrop-blur">
                            <i data-lucide="{{ $stat[0] }}" class="size-5 text-cyan-300"></i>
                            <strong class="mt-3 block font-display text-2xl">{{ $stat[1] }}</strong>
                            <small class="text-slate-300">{{ $stat[2] }}</small>
                        </div>
                    @endforeach
                </div>
            </div>

            <p class="relative z-10 shrink-0 text-xs text-slate-400">
                © {{ date('Y') }} {{ $siteSettings['name'] ?? 'JobPortal' }}. All rights reserved. v1
            </p>
        </section>

        {{-- Only the right panel is scrollable --}}
        <section class="relative h-screen overflow-y-auto bg-slate-50">
            <div class="relative flex min-h-full justify-center px-5 py-8 sm:px-8 sm:py-10 lg:px-10 xl:px-14">
                <a
                    href="{{ route('home') }}"
                    class="absolute left-5 top-5 z-10 inline-flex items-center gap-2 text-sm font-bold text-slate-500 transition hover:text-brand-600 sm:left-8 sm:top-8"
                >
                    <i data-lucide="arrow-left" class="size-4"></i>
                    Back to home
                </a>

                <div class="my-auto w-full max-w-xl pt-12 lg:pt-8">
                    <a href="{{ route('home') }}" class="mb-8 flex items-center justify-center gap-3 lg:hidden">
                        <span class="grid size-11 place-items-center rounded-2xl bg-gradient-to-br from-emerald-400 via-cyan-500 to-blue-600 text-white">
                            @if(!empty($siteSettings['logo']))
                                <img src="{{ asset('storage/'.$siteSettings['logo']) }}" alt="{{ $siteSettings['name'] }}" class="h-full w-full rounded-2xl object-contain">
                            @else
                            <i data-lucide="briefcase-business" class="size-5"></i>
                            @endif
                        </span>
                        <strong class="min-w-0 break-words font-display text-2xl">{{ $siteSettings['name'] ?? 'JobPortal' }}</strong>
                    </a>

                    @if (session('success'))
                        <div class="mb-6 flex items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800">
                            <i data-lucide="circle-check" class="mt-0.5 size-5 shrink-0"></i>
                            <p>{{ session('success') }}</p>
                        </div>
                    @endif

                    @yield('content')

                    <p class="mt-8 text-center text-xs text-slate-400 lg:hidden">
                        © {{ date('Y') }} {{ $siteSettings['name'] ?? 'JobPortal' }}. All rights reserved. v1
                    </p>
                </div>
            </div>
        </section>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            lucide.createIcons();
        });
    </script>
</body>
</html>
