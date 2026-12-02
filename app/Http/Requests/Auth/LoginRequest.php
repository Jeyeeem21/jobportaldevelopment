<?php

namespace App\Http\Requests\Auth;

use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use App\Models\SiteSetting;
use App\Models\User;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email', 'max:255'],
            'password' => ['required', 'string'],
            'remember' => ['nullable', 'boolean'],
        ];
    }

    public function authenticate(): User
    {
        $this->ensureIsNotRateLimited();

        $credentials = [
            'email' => strtolower($this->string('email')->toString()),
            'password' => $this->string('password')->toString(),
        ];

        $guard = Auth::guard('web');
        $valid = $guard->validate($credentials);
        $user = $guard->getLastAttempted();

        if (! $valid || ($user->status !== 'active' && ! $user->needsRegistrationOtp())) {
            RateLimiter::hit($this->throttleKey(), max(60, (int) SiteSetting::getValue('login_lockout_minutes', 1) * 60));

            throw ValidationException::withMessages([
                'email' => 'The provided credentials are incorrect, or this account is not active.',
            ]);
        }

        RateLimiter::clear($this->throttleKey());

        return $user;
    }

    private function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), max(1, (int) SiteSetting::getValue('login_max_attempts', 5)))) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'email' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    private function throttleKey(): string
    {
        return Str::transliterate(
            Str::lower($this->string('email')).'|'.$this->ip()
        );
    }
}
