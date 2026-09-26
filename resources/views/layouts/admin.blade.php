<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Portal') — {{ $siteSettings['name'] ?? config('app.name', 'JobPortal') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
    @if(!empty($siteSettings['favicon']))
        <link rel="icon" href="{{ asset('storage/'.$siteSettings['favicon']) }}">
    @endif
</head>
<body x-data="{ sidebarOpen: false }" class="min-h-screen bg-slate-100 font-sans text-slate-900">
<div class="min-h-screen lg:grid lg:grid-cols-[290px_minmax(0,1fr)]">
    <x-admin.sidebar />
    <div class="min-w-0">
        <x-admin.header />
        <main class="px-5 py-7 sm:px-7 lg:px-10">
            @if(session('success'))
                <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800">{{ session('success') }}</div>
            @endif
            @if($errors->any())
                <div class="mb-6 rounded-2xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-700">
                    <ul class="list-inside list-disc">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                </div>
            @endif
            @yield('content')
        </main>
    </div>
</div>
<script>document.addEventListener('DOMContentLoaded', () => lucide.createIcons());</script>
    @stack('scripts')
</body>
</html>
