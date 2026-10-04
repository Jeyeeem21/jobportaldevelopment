@extends('layouts.public')
@section('title', $resource['title'].' — '.($siteSettings['name'] ?? 'JobPortal'))
@section('meta_description', $resource['description'])
@section('content')
<article class="mx-auto max-w-4xl px-5 py-16">
    <a href="{{ route('resources.index') }}" class="text-sm font-bold text-brand-600">Back to Career Resources</a>
    <p class="mt-8 text-xs font-bold uppercase text-brand-600">{{ $resource['category'] }}</p>
    <h1 class="mt-3 font-display text-3xl font-extrabold sm:text-4xl">{{ $resource['title'] }}</h1>
    <p class="mt-5 leading-8 text-slate-600">{{ $resource['description'] }}</p>
    <ol class="mt-8 list-decimal space-y-5 pl-6 leading-8 text-slate-600">@foreach($tips as $tip)<li>{{ $tip }}</li>@endforeach</ol>
    <a href="{{ route('jobs.index') }}" class="mt-10 inline-flex rounded-xl bg-brand-600 px-5 py-3 text-sm font-bold text-white">Explore Jobs</a>
</article>
@endsection
