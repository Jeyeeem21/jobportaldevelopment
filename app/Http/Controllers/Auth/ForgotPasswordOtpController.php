<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\PasswordResetOtpMail;
use App\Models\PasswordResetOtp;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class ForgotPasswordOtpController extends Controller
{
    private const EXPIRES_MINUTES = 10;
    private const MAX_ATTEMPTS = 5;
    private const RESEND_SECONDS = 60;

    public function showEmailForm(): View
    {
        return view('auth.forgot-password');
    }

    public function sendOtp(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email', 'exists:users,email'],
        ]);

        $email = Str::lower(trim($data['email']));
        $key = 'password-otp-send:'.$request->ip().':'.$email;

        if (RateLimiter::tooManyAttempts($key, 5)) {
            return back()->withErrors([
                'email' => 'Too many OTP requests. Please try again later.',
            ])->withInput();
        }

        $latest = PasswordResetOtp::where('email', $email)
            ->whereNull('used_at')->latest()->first();

        if ($latest?->last_sent_at) {
            $elapsed = $latest->last_sent_at->diffInSeconds(now());

            if ($elapsed < self::RESEND_SECONDS) {
                return back()->withErrors([
                    'email' => 'Please wait '.(self::RESEND_SECONDS - $elapsed).' seconds before requesting another OTP.',
                ])->withInput();
            }
        }

        RateLimiter::hit($key, 3600);

        PasswordResetOtp::where('email', $email)
            ->whereNull('used_at')->delete();

        $otp = (string) random_int(100000, 999999);

        PasswordResetOtp::create([
            'email' => $email,
            'otp_hash' => Hash::make($otp),
            'attempts' => 0,
            'expires_at' => now()->addMinutes(self::EXPIRES_MINUTES),
            'last_sent_at' => now(),
        ]);

        $user = User::where('email', $email)->firstOrFail();

        Mail::to($email)->send(new PasswordResetOtpMail(
            $otp,
            $user->first_name ?: 'User',
            self::EXPIRES_MINUTES
        ));

        $request->session()->put('password_reset_email', $email);
        $request->session()->forget([
            'password_reset_otp_id',
            'password_reset_otp_verified',
        ]);

        return redirect()->route('password.otp.verify.form')
            ->with('success', 'A 6-digit OTP was sent to your email.');
    }

    public function showVerifyForm(Request $request): View|RedirectResponse
    {
        if (! $request->session()->has('password_reset_email')) {
            return redirect()->route('password.request');
        }

        return view('auth.verify-password-otp', [
            'email' => $request->session()->get('password_reset_email'),
            'cooldown' => self::RESEND_SECONDS,
        ]);
    }

    public function verifyOtp(Request $request): RedirectResponse
    {
        $data = $request->validate(['otp' => ['required', 'digits:6']]);
        $email = $request->session()->get('password_reset_email');

        if (! $email) {
            return redirect()->route('password.request');
        }

        $record = PasswordResetOtp::where('email', $email)
            ->whereNull('used_at')->latest()->first();

        if (! $record || $record->expires_at->isPast()) {
            return back()->withErrors([
                'otp' => 'The OTP has expired. Please request a new code.',
            ]);
        }

        if ($record->attempts >= self::MAX_ATTEMPTS) {
            $record->delete();

            return back()->withErrors([
                'otp' => 'Maximum OTP attempts reached. Please request a new code.',
            ]);
        }

        if (! Hash::check($data['otp'], $record->otp_hash)) {
            $record->increment('attempts');

            return back()->withErrors([
                'otp' => 'Invalid OTP. Please try again.',
            ]);
        }

        $record->update(['verified_at' => now()]);

        $request->session()->put('password_reset_otp_id', $record->id);
        $request->session()->put('password_reset_otp_verified', true);

        return redirect()->route('password.otp.reset.form')
            ->with('success', 'OTP verified successfully.');
    }

    public function resendOtp(Request $request): RedirectResponse
    {
        $email = $request->session()->get('password_reset_email');

        if (! $email) {
            return redirect()->route('password.request');
        }

        $request->merge(['email' => $email]);

        return $this->sendOtp($request);
    }

    public function showResetForm(Request $request): View|RedirectResponse
    {
        $record = $this->verifiedRecord($request);

        if (! $record) {
            return redirect()->route('password.request')
                ->withErrors(['email' => 'Your reset session has expired.']);
        }

        return view('auth.reset-password-otp', [
            'email' => $record->email,
        ]);
    }

    public function resetPassword(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'password' => [
                'required',
                'confirmed',
                Password::min(8)->mixedCase()->numbers()->symbols(),
            ],
        ]);

        $record = $this->verifiedRecord($request);

        if (! $record) {
            return redirect()->route('password.request')
                ->withErrors(['email' => 'Your reset session has expired.']);
        }

        $user = User::where('email', $record->email)->firstOrFail();

        $user->update([
            'password' => $data['password'],
            'remember_token' => Str::random(60),
        ]);

        $record->update(['used_at' => now()]);

        $request->session()->forget([
            'password_reset_email',
            'password_reset_otp_id',
            'password_reset_otp_verified',
        ]);

        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Password reset successfully. You may now log in.');
    }

    private function verifiedRecord(Request $request): ?PasswordResetOtp
    {
        if (! $request->session()->get('password_reset_otp_verified')) {
            return null;
        }

        return PasswordResetOtp::whereKey(
                $request->session()->get('password_reset_otp_id')
            )
            ->where('email', $request->session()->get('password_reset_email'))
            ->whereNotNull('verified_at')
            ->whereNull('used_at')
            ->where('expires_at', '>', now())
            ->first();
    }
}
