<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $title }}</title>

    @vite(['resources/css/app.css'])
</head>

<body class="min-h-screen bg-slate-950 text-white antialiased">
    <div class="relative isolate flex min-h-screen items-center justify-center overflow-hidden px-6 py-12">

        {{-- Background decoration --}}
        <div class="pointer-events-none absolute inset-x-0 top-0 -z-10 h-96 bg-gradient-to-b from-brand-600/20 to-transparent"
            aria-hidden="true"></div>

        <div class="pointer-events-none absolute left-1/2 top-1/2 -z-10 size-[32rem] -translate-x-1/2 -translate-y-1/2 rounded-full bg-brand-500/10 blur-3xl"
            aria-hidden="true"></div>

        <main class="w-full max-w-2xl">
            <section
                class="rounded-[2rem] border border-white/10 bg-white/[0.06] p-8 text-center shadow-2xl shadow-black/20 backdrop-blur sm:p-12">

                {{-- Icon --}}
                <div
                    class="mx-auto grid size-20 place-items-center rounded-3xl border border-white/10 bg-brand-600 shadow-lg shadow-brand-950/30">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="size-9"
                        aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 3a2 2 0 0 1 2 2v.35a7.2 7.2 0 0 1 1.7.7l.25-.25a2 2 0 1 1 2.83 2.83l-.25.25c.3.54.54 1.1.7 1.7H19.5a2 2 0 0 1 0 4h-.35a7.2 7.2 0 0 1-.7 1.7l.25.25a2 2 0 1 1-2.83 2.83l-.25-.25a7.2 7.2 0 0 1-1.7.7V20a2 2 0 0 1-4 0v-.35a7.2 7.2 0 0 1-1.7-.7l-.25.25a2 2 0 1 1-2.83-2.83l.25-.25a7.2 7.2 0 0 1-.7-1.7H4.5a2 2 0 0 1 0-4h.35a7.2 7.2 0 0 1 .7-1.7l-.25-.25A2 2 0 1 1 8.13 5.8l.25.25a7.2 7.2 0 0 1 1.7-.7V5a2 2 0 0 1 2-2Z" />
                        <circle cx="12" cy="12" r="2.75" />
                    </svg>
                </div>

                {{-- Status --}}
                <div class="mt-7">
                    <span
                        class="inline-flex items-center gap-2 rounded-full border border-amber-400/20 bg-amber-400/10 px-3 py-1.5 text-xs font-bold uppercase tracking-[0.18em] text-amber-300">
                        <span class="size-2 rounded-full bg-amber-300"></span>
                        Maintenance Mode
                    </span>
                </div>

                {{-- Message --}}
                <h1 class="mt-6 text-balance text-3xl font-extrabold tracking-tight text-white sm:text-5xl">
                    {{ $title }}
                </h1>

                <p class="mx-auto mt-5 max-w-xl text-pretty text-sm leading-7 text-slate-300 sm:text-base sm:leading-8">
                    {{ $message }}
                </p>

                {{-- Footer message --}}
                <div class="mt-8 border-t border-white/10 pt-6">
                    <p class="text-xs leading-6 text-slate-400">
                        We are currently performing scheduled improvements.
                        Please check back again shortly.
                    </p>
                </div>

            </section>

            <p class="mt-6 text-center text-xs text-slate-500">
                &copy; {{ now()->year }} {{ config('app.name', 'JobPortal') }}.
                All rights reserved. v1
            </p>
        </main>
    </div>
</body>

</html>
