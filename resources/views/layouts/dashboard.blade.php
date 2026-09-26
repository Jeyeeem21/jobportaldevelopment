<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') — {{ $siteSettings['name'] ?? config('app.name', 'JobPortal') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @if(!empty($siteSettings['favicon']))
        <link rel="icon" href="{{ asset('storage/'.$siteSettings['favicon']) }}">
    @endif
</head>
<body class="min-h-screen bg-slate-100 font-sans text-slate-900">
<header class="border-b border-white/10 bg-navy-950 text-white">
    <div class="mx-auto flex h-20 max-w-7xl items-center justify-between px-5 lg:px-8">
        <a href="{{ route('home') }}" class="flex items-center gap-3">
            <span class="grid size-10 place-items-center rounded-xl bg-gradient-to-br from-emerald-400 via-cyan-500 to-blue-600">
                <i data-lucide="briefcase-business" class="size-5"></i>
            </span>
            <strong class="font-display text-xl">OSY_SkiMat</strong>
        </a>

        <div class="flex items-center gap-4">
            <div class="hidden text-right sm:block">
                <strong class="block text-sm">{{ auth()->user()->full_name }}</strong>
                <small class="capitalize text-slate-400">{{ auth()->user()->role }}</small>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="inline-flex items-center gap-2 rounded-xl border border-white/15 px-4 py-2.5 text-sm font-bold hover:bg-white/10">
                    <i data-lucide="log-out" class="size-4"></i>
                    Logout
                </button>
            </form>
        </div>
    </div>
</header>

<main class="mx-auto max-w-7xl px-5 py-10 lg:px-8">
    @if (session('success'))
        <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800">
            {{ session('success') }}
        </div>
    @endif

    @yield('content')
</main>

<script>
    document.addEventListener('DOMContentLoaded', () => lucide.createIcons());
</script>
</body>
</html>
