@extends('layouts.app')

@section('title', $registration ? 'Verify Registration' : 'Verify Sign-in')

@section('content')
<section class="grid min-h-[65vh] place-items-center bg-slate-100 px-5 py-12">
    <div class="w-full max-w-md rounded-3xl border border-slate-200 bg-white p-7 shadow-sm sm:p-9">
        <h1 class="font-display text-3xl font-extrabold">{{ $registration ? 'Verify Registration' : 'Verify Sign-in' }}</h1>
        <p class="mt-3 text-sm leading-6 text-slate-600">Enter the six-digit code sent to your account email. It expires after five minutes.</p>

        <form action="{{ route('login.otp.verify') }}" method="POST" class="mt-6 space-y-4">
            @csrf
            <label for="otp" class="block text-sm font-bold">Verification code</label>
            <input id="otp" name="otp" type="text" inputmode="numeric" autocomplete="one-time-code" pattern="[0-9]{6}" maxlength="6" required autofocus class="min-h-14 w-full rounded-xl border border-slate-300 px-4 text-center text-2xl font-bold tracking-[.35em]">
            @error('otp')
                <p role="alert" class="text-sm text-rose-700">{{ $message }}</p>
            @enderror
            <button class="min-h-12 w-full rounded-xl bg-brand-700 px-4 text-sm font-bold text-white">{{ $registration ? 'Verify and Activate Account' : 'Verify and Sign In' }}</button>
        </form>
        <form action="{{ route('login.otp.resend') }}" method="POST" class="mt-4"
            x-data="{
                seconds: @js($resendSeconds),
                timer: null,
                init() {
                    const until = Date.now() + this.seconds * 1000;
                    this.timer = setInterval(() => {
                        this.seconds = Math.max(0, Math.ceil((until - Date.now()) / 1000));
                        if (!this.seconds) clearInterval(this.timer);
                    }, 250);
                },
                destroy() { clearInterval(this.timer); }
            }">
            @csrf
            <button type="submit" :disabled="seconds > 0"
                class="min-h-11 w-full rounded-xl border border-slate-300 px-4 text-sm font-bold text-brand-700 disabled:cursor-not-allowed disabled:text-slate-500"
                x-text="seconds > 0 ? 'Resend code in ' + seconds + 's' : 'Resend code'">Resend code</button>
            @error('resend')
                <p role="alert" class="mt-2 text-sm text-rose-700">{{ $message }}</p>
            @enderror
            @if (session('otp_status'))
                <p role="status" class="mt-2 text-sm text-emerald-700">{{ session('otp_status') }}</p>
            @endif
        </form>
        <a href="{{ route('login') }}" class="mt-5 inline-block text-sm font-bold text-brand-700">Back to sign-in</a>
    </div>
</section>
@endsection
