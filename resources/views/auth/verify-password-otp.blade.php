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

<div x-data="{otp:'',seconds:{{ $cooldown }},init(){setInterval(()=>{if(this.seconds>0)this.seconds--},1000)}}" class="text-center">
<span class="mx-auto grid size-16 place-items-center rounded-2xl bg-brand-50 text-brand-600"><i data-lucide="mail-check" class="size-8"></i></span>
<h1 class="mt-6 font-display text-3xl font-extrabold">Verify Email OTP</h1>
<p class="mt-3 text-sm leading-7 text-slate-500">Enter the code sent to <strong>{{ $email }}</strong>.</p>
@if(session('success'))<div class="mt-6 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-700">{{ session('success') }}</div>@endif
@if($errors->any())<div class="mt-6 rounded-2xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-700">{{ $errors->first() }}</div>@endif
<form action="{{ route('password.otp.verify') }}" method="POST" class="mt-7">@csrf
<input name="otp" x-model="otp" type="text" inputmode="numeric" maxlength="6" required class="min-h-16 w-full rounded-2xl border border-slate-200 bg-slate-50 text-center font-display text-3xl font-extrabold tracking-[.45em] outline-none focus:border-brand-500 focus:ring-4 focus:ring-brand-100">
<button :disabled="otp.length!==6" :class="otp.length!==6?'opacity-50 cursor-not-allowed':''" class="mt-6 min-h-14 w-full rounded-2xl bg-gradient-to-r from-brand-600 to-fuchsia-600 text-sm font-extrabold text-white">Verify OTP</button>
</form>
<form action="{{ route('password.otp.resend') }}" method="POST" class="mt-5">@csrf
<button :disabled="seconds>0" class="text-sm font-bold text-brand-600"><span x-show="seconds>0">Resend in <span x-text="seconds"></span>s</span><span x-show="seconds===0">Resend OTP</span></button>
</form>
</div>

</div></main>
<script>document.addEventListener('DOMContentLoaded',()=>lucide.createIcons())</script>
</body></html>
