@extends('layouts.dashboard')
@section('title', 'Employer Dashboard')
@section('content')
<div class="rounded-3xl bg-gradient-to-br from-blue-800 to-brand-800 p-8 text-white shadow-xl">
    <span class="text-xs font-extrabold uppercase tracking-[0.2em] text-cyan-300">Employer Portal</span>
    <h1 class="mt-3 font-display text-4xl font-extrabold">Welcome, {{ auth()->user()->first_name }}!</h1>
    <p class="mt-3 text-blue-100">Your employer account is ready. The next step is creating your company profile and posting jobs.</p>
</div>
@endsection
