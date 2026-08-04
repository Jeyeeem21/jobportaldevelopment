@extends('layouts.dashboard')
@section('title', 'Admin Dashboard')
@section('content')
<div class="rounded-3xl bg-gradient-to-br from-navy-950 to-brand-800 p-8 text-white shadow-xl">
    <span class="text-xs font-extrabold uppercase tracking-[0.2em] text-cyan-300">Administrator</span>
    <h1 class="mt-3 font-display text-4xl font-extrabold">Welcome, {{ auth()->user()->first_name }}!</h1>
    <p class="mt-3 text-slate-300">Your admin dashboard authentication is working. We will build the full dashboard next.</p>
</div>
@endsection
