<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<script src="https://unpkg.com/lucide@latest"></script>
@vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100">
<main class="flex min-h-screen items-center justify-center px-5 py-10">
<div class="w-full max-w-lg rounded-[2rem] border border-slate-200 bg-white p-7 shadow-xl sm:p-9">

<div class="text-center">
<span class="mx-auto grid size-16 place-items-center rounded-2xl bg-brand-50 text-brand-600"><i data-lucide="key-round" class="size-8"></i></span>
<h1 class="mt-6 font-display text-3xl font-extrabold">Forgot Password?</h1>
<p class="mt-3 text-sm leading-7 text-slate-500">Enter your registered email and we will send a 6-digit OTP.</p>
</div>
@if($errors->any())<div class="mt-6 rounded-2xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-700">{{ $errors->first() }}</div>@endif
<form action="{{ route('password.otp.send') }}" method="POST" class="mt-7">@csrf
<label class="mb-2 block text-sm font-bold">Email Address</label>
<input name="email" type="email" value="{{ old('email') }}" required autofocus class="min-h-14 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 text-sm outline-none focus:border-brand-500 focus:ring-4 focus:ring-brand-100" placeholder="you@example.com">
<button class="mt-6 min-h-14 w-full rounded-2xl bg-gradient-to-r from-brand-600 to-fuchsia-600 text-sm font-extrabold text-white">Send OTP</button>
</form>
<a href="{{ route('login') }}" class="mt-6 flex justify-center text-sm font-bold text-slate-500">Back to Login</a>

</div></main>
<script>document.addEventListener('DOMContentLoaded',()=>lucide.createIcons())</script>
</body></html>
