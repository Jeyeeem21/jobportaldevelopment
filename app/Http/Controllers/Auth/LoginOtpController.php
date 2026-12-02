<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\LoginCode;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Support\PortalSignIn;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

class LoginOtpController extends Controller
{
    private const RESEND_DELAY = 60;

    public function start(Request $request, User $user, bool $remember): RedirectResponse
    {
        return $this->issue($request, $user, $remember);
    }

    private function issue(Request $request, User $user, bool $remember, ?string $previousDigest = null): RedirectResponse
    {
        $previous = $request->session()->get('login_challenge');
        $returnRoute = $previousDigest ? 'login.otp' : 'login';
        $errorField = $previousDigest ? 'resend' : 'email';
        if (! RateLimiter::attempt('login-otp-send:'.$user->id, 3, fn () => true, 300)) {
            return redirect()->route($returnRoute)->withErrors([$errorField => 'Too many verification codes requested. Try again in a few minutes.']);
        }

        $id = Str::random(40);
        do {
            $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        } while ($previousDigest && hash_equals($previousDigest, $this->digest($previous, $code)));
        $expiresAt = now()->addMinutes(5);

        DB::table('login_otp_attempts')->insert([
            'user_id' => $user->id,
            'challenge_key' => hash('sha256', $id),
            'status' => 'pending',
            'expires_at' => $expiresAt,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        Cache::put('login-otp:'.$id, [
            'user_id' => $user->id,
            'email' => $user->email,
            'remember' => $remember,
            'registration' => $user->needsRegistrationOtp(),
            'digest' => $this->digest($id, $code),
            'expires_at' => $expiresAt->timestamp,
            'resend_at' => now()->timestamp + self::RESEND_DELAY,
            'attempts' => 0,
        ], $expiresAt);

        try {
            Mail::to($user->email)->send(new LoginCode($code, $user->needsRegistrationOtp()));
        } catch (Throwable $exception) {
            Cache::forget('login-otp:'.$id);
            $this->updateHistory($id, 'pending', ['status' => 'delivery_failed']);
            report($exception);

            return redirect()->route($returnRoute)->withErrors([$errorField => 'We could not send your verification code. Please try again.']);
        }

        if ($previous) {
            Cache::forget('login-otp:'.$previous);
            $this->updateHistory($previous, 'sent', ['status' => 'superseded', 'otp_code' => null]);
        }

        $localPreview = app()->isLocal() && config('cache.local_login_otp_preview')
            && in_array($request->server('REMOTE_ADDR'), ['127.0.0.1', '::1'], true)
            && in_array($request->getHost(), ['localhost', '127.0.0.1', '::1', '[::1]'], true);
        if ($localPreview) {
            DB::table('login_otp_attempts')
                ->whereNotNull('otp_code')
                ->where('expires_at', '<=', now())
                ->update(['otp_code' => null]);
        }
        $this->updateHistory($id, 'pending', ['status' => 'sent', 'otp_code' => $localPreview ? $code : null]);
        $request->session()->regenerate(true);
        $request->session()->put('login_challenge', $id);

        $redirect = redirect()->route('login.otp');

        return $previousDigest ? $redirect->with('otp_status', 'A new verification code was sent.') : $redirect;
    }

    public function show(Request $request): View|RedirectResponse
    {
        $id = $request->session()->get('login_challenge');
        $challenge = $id ? Cache::get('login-otp:'.$id) : null;

        return $challenge
            ? view('auth.verify-login-otp', ['resendSeconds' => $this->resendSeconds($challenge), 'registration' => $challenge['registration'] ?? false])
            : $this->expired($request);
    }

    public function resend(Request $request): RedirectResponse
    {
        $id = $request->session()->get('login_challenge');
        if (! $id) {
            return $this->expired($request);
        }

        $response = Cache::lock('login-otp:'.$id.':verify', 120)->get(function () use ($request, $id) {
            $challenge = Cache::get('login-otp:'.$id);
            if (! $challenge || $challenge['expires_at'] <= now()->timestamp) {
                return $this->expired($request);
            }

            $seconds = $this->resendSeconds($challenge);
            if ($seconds > 0) {
                return redirect()->route('login.otp')->withErrors(['resend' => "Wait {$seconds} seconds before requesting a new code."]);
            }

            $user = $this->challengeUser($challenge);

            return $user
                ? $this->issue($request, $user, $challenge['remember'], $challenge['digest'])
                : $this->expired($request);
        });

        return $response ?: redirect()->route('login.otp')->withErrors(['resend' => 'A verification request is already in progress.']);
    }

    public function verify(Request $request): RedirectResponse
    {
        $validated = $request->validate(['otp' => ['required', 'digits:6']]);
        $id = $request->session()->get('login_challenge');

        if (! $id) {
            return $this->expired($request);
        }

        $key = 'login-otp:'.$id;
        $result = Cache::lock($key.':verify', 10)->get(function () use ($key, $id, $validated) {
            $challenge = Cache::get($key);
            if (! $challenge || $challenge['expires_at'] <= now()->timestamp) {
                return null;
            }

            if (! hash_equals($challenge['digest'], $this->digest($id, $validated['otp']))) {
                $attempts = ++$challenge['attempts'];
                $updates = ['failed_attempts' => $attempts];
                if ($attempts >= 5) {
                    $this->updateHistory($id, 'sent', $updates + ['status' => 'attempt_limit', 'otp_code' => null]);
                    Cache::forget($key);

                    return null;
                }

                $this->updateHistory($id, 'sent', $updates);
                Cache::put($key, $challenge, $challenge['expires_at'] - now()->timestamp);

                return 'incorrect';
            }

            $this->updateHistory($id, 'sent', ['status' => 'verified', 'verified_at' => now(), 'otp_code' => null]);
            Cache::forget($key);

            return $challenge;
        });

        if ($result === 'incorrect') {
            return back()->withErrors(['otp' => 'The verification code is incorrect.']);
        }

        if ($result === false) {
            return back()->withErrors(['otp' => 'A verification request is already in progress.']);
        }

        if (! $result) {
            return $this->expired($request);
        }

        $user = $this->challengeUser($result);
        if (! $user) {
            return $this->expired($request);
        }

        if ($result['registration'] ?? false) {
            $activated = User::query()->whereKey($user->id)
                ->where('email', $result['email'])->where('status', 'pending')->whereNull('email_verified_at')
                ->update(['status' => 'active', 'email_verified_at' => now()]);
            if (! $activated) {
                return $this->expired($request);
            }

            event(new Registered($user->refresh()));
        }

        return PortalSignIn::complete($request, $user, $result['remember']);
    }

    private function challengeUser(array $challenge): ?User
    {
        $user = User::query()->where('email', $challenge['email'])->find($challenge['user_id']);

        if ($challenge['registration'] ?? false) {
            return $user?->needsRegistrationOtp() ? $user : null;
        }

        return $user?->status === 'active' ? $user : null;
    }

    private function expired(Request $request): RedirectResponse
    {
        $id = $request->session()->pull('login_challenge');
        if ($id) {
            DB::table('login_otp_attempts')
                ->where('challenge_key', hash('sha256', $id))
                ->where('status', 'sent')
                ->where('expires_at', '<=', now())
                ->update(['status' => 'expired', 'otp_code' => null, 'updated_at' => now()]);
        }

        return redirect()->route('login')->withErrors(['email' => 'The verification code expired or reached its attempt limit. Sign in to request another code.']);
    }

    private function resendSeconds(array $challenge): int
    {
        return max(0, ($challenge['resend_at'] ?? $challenge['expires_at'] - 240) - now()->timestamp);
    }

    private function updateHistory(string $id, string $currentStatus, array $updates): void
    {
        DB::table('login_otp_attempts')
            ->where('challenge_key', hash('sha256', $id))
            ->where('status', $currentStatus)
            ->update($updates + ['updated_at' => now()]);
    }

    private function digest(string $id, string $code): string
    {
        return hash_hmac('sha256', $id.':'.$code, config('app.key'));
    }
}
