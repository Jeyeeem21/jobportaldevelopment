@extends('layouts.public')
@section('title', $title.' — '.($siteSettings['name'] ?? 'JobPortal'))
@section('content')
<section class="mx-auto max-w-4xl px-5 py-16">
    <h1 class="font-display text-3xl font-extrabold">{{ $title }}</h1>
    @if(filled($content))
        <div class="mt-8 whitespace-pre-wrap break-words text-sm leading-8 text-slate-600">{{ $content }}</div>
    @else
        <p class="mt-6 text-sm leading-7 text-slate-600">This document is not available yet. Please contact {{ $siteSettings['name'] ?? 'the site administrator' }} for details before creating an account.</p>
        @if(!empty($siteSettings['contact_email']))<a class="mt-4 inline-block font-bold text-brand-600" href="mailto:{{ $siteSettings['contact_email'] }}">{{ $siteSettings['contact_email'] }}</a>@endif
    @endif
</section>
@endsection
