<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="@yield('meta_description', \App\Models\SiteSetting::getValue('meta_description', $siteSettings['description'] ?? ''))">
    <meta name="keywords" content="{{ \App\Models\SiteSetting::getValue('meta_keywords', '') }}">
    <meta property="og:title" content="@yield('title', \App\Models\SiteSetting::getValue('meta_title', $siteSettings['name'] ?? 'JobPortal'))">
    <meta property="og:description" content="@yield('meta_description', \App\Models\SiteSetting::getValue('meta_description', $siteSettings['description'] ?? ''))">
    @if(\App\Models\SiteSetting::getValue('og_image'))<meta property="og:image" content="{{ asset('storage/'.\App\Models\SiteSetting::getValue('og_image')) }}">@endif
    <title>@yield('title', \App\Models\SiteSetting::getValue('meta_title', $siteSettings['name'] ?? 'JobPortal'))</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

    <script src="https://unpkg.com/lucide@latest"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @if(!empty($siteSettings['favicon']))
        <link rel="icon" href="{{ asset('storage/'.$siteSettings['favicon']) }}">
    @endif
    @if(\App\Models\SiteSetting::getValue('google_analytics_id'))
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ \App\Models\SiteSetting::getValue('google_analytics_id') }}"></script>
        <script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments)}gtag('js',new Date());gtag('config',@json(\App\Models\SiteSetting::getValue('google_analytics_id')));</script>
    @endif
</head>
<body class="min-h-screen bg-slate-50 font-sans text-slate-900 antialiased">
    <x-navbar />

    <main>
        @yield('content')
    </main>

    <x-footer />

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            lucide.createIcons();
        });
    </script>
</body>
</html>
