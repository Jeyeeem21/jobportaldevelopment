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

<div x-data="{p:'',c:'',show:false,valid(){return this.p.length>=8&&/[A-Z]/.test(this.p)&&/[a-z]/.test(this.p)&&/[0-9]/.test(this.p)&&/[^A-Za-z0-9]/.test(this.p)&&this.p===this.c}}">
<div class="text-center">
<span class="mx-auto grid size-16 place-items-center rounded-2xl bg-brand-50 text-brand-600"><i data-lucide="lock-keyhole" class="size-8"></i></span>
<h1 class="mt-6 font-display text-3xl font-extrabold">Create New Password</h1>
<p class="mt-3 text-sm text-slate-500">{{ $email }}</p>
</div>
@if($errors->any())<div class="mt-6 rounded-2xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-700">{{ $errors->first() }}</div>@endif
<form action="{{ route('password.otp.reset') }}" method="POST" class="mt-7 space-y-5">@csrf
<div><label class="mb-2 block text-sm font-bold">New Password</label><input name="password" x-model="p" :type="show?'text':'password'" required class="min-h-14 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4"></div>
<div><label class="mb-2 block text-sm font-bold">Confirm Password</label><input name="password_confirmation" x-model="c" :type="show?'text':'password'" required class="min-h-14 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4"></div>
<label class="flex items-center gap-2 text-sm text-slate-600"><input type="checkbox" x-model="show"> Show passwords</label>
<div class="rounded-2xl bg-slate-50 p-5 text-sm text-slate-500">Required: 8+ characters, uppercase, lowercase, number, symbol, and matching confirmation.</div>
<button :disabled="!valid()" :class="!valid()?'opacity-50 cursor-not-allowed':''" class="min-h-14 w-full rounded-2xl bg-gradient-to-r from-brand-600 to-fuchsia-600 text-sm font-extrabold text-white">Reset Password</button>
</form>
</div>

</div></main>
<script>document.addEventListener('DOMContentLoaded',()=>lucide.createIcons())</script>
</body></html>
