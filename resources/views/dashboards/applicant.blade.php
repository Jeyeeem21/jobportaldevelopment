@extends('layouts.dashboard')
@section('title', 'Applicant Dashboard')
@section('content')
<div class="rounded-3xl bg-gradient-to-br from-brand-700 to-fuchsia-700 p-8 text-white shadow-xl">
    <span class="text-xs font-extrabold uppercase tracking-[0.2em] text-fuchsia-200">Applicant Portal</span>
    <h1 class="mt-3 font-display text-4xl font-extrabold">Welcome, {{ auth()->user()->first_name }}!</h1>
    <p class="mt-3 text-fuchsia-100">Your applicant account is ready. The next step is completing your profile and exploring jobs.</p>
</div>
@endsection
