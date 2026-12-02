<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\ApplicantProfile;
use App\Models\SiteSetting;
use App\Support\PortalSignIn;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

class GoogleAuthController extends Controller
{
    public function redirect(): RedirectResponse
    {
        return Socialite::driver('google')
            ->redirect();
    }

    public function callback(Request $request, LoginOtpController $otp): RedirectResponse
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (Throwable $e) {
            report($e);

            return redirect()
                ->route('login')
                ->withErrors([
                    'google' => 'Unable to sign in with Google. Please try again.',
                ]);
        }

        $email = strtolower(trim((string) $googleUser->getEmail()));
        $googleId = (string) $googleUser->getId();

        if ($email === '' || $googleId === '') {
            return redirect()
                ->route('login')
                ->withErrors([
                    'google' => 'Google did not return the required account information.',
                ]);
        }

        if (($googleUser->getRaw()['email_verified'] ?? false) !== true) {
            return redirect()->route('login')->withErrors([
                'google' => 'Verify your email with Google before signing in.',
            ]);
        }

        $user = DB::transaction(function () use (
            $googleUser,
            $email,
            $googleId
        ): User {
            /*
             * First try the linked Google account.
             */
            $user = User::query()
                ->withTrashed()
                ->where('google_id', $googleId)
                ->first();

            /*
             * Otherwise link by verified Google email.
             * This prevents duplicate accounts.
             */
            if (! $user) {
                $user = User::query()
                    ->withTrashed()
                    ->whereRaw('LOWER(email) = ?', [$email])
                    ->first();
            }

            /*
             * Existing Admin/Employer accounts must NEVER be converted to
             * Applicant just because the same Google email was used.
             */
            if ($user?->trashed()) {
                throw ValidationException::withMessages(['google' => 'This account has been deleted. Please contact support.']);
            }
            if ($user && $user->role !== 'applicant') {
                throw ValidationException::withMessages(['google' => 'Google sign-in is available for Applicant accounts only.']);
            }

            /*
             * Existing applicant: link Google ID if not yet linked.
             */
            if ($user) {
                if ($user->needsRegistrationOtp()) {
                    if ($user->google_id !== $googleId) {
                        throw ValidationException::withMessages(['google' => 'Sign in with your password and finish verifying your email first.']);
                    }

                    return $user;
                }

                if (
                    $user->google_id
                    && $user->google_id !== $googleId
                ) {
                    throw ValidationException::withMessages(['google' => 'This applicant account is already linked to another Google account.']);
                }

                $user->google_id = $googleId;

                if (! $user->email_verified_at) {
                    $user->email_verified_at = now();
                }

                $this->fillMissingGoogleName(
                    $user,
                    $googleUser->getName()
                );

                $user->save();

                ApplicantProfile::firstOrCreate(
                    ['user_id' => $user->id],
                    ['profile_completion' => 10, 'is_searchable' => true]
                );

                return $user;
            }

            /*
             * New Google user = Applicant only.
             */
            if (! SiteSetting::getValue('registration_enabled', true) || ! SiteSetting::getValue('allow_applicant_registration', true)) {
                throw ValidationException::withMessages(['google' => 'Applicant registration is currently disabled.']);
            }

            [$firstName, $lastName] = $this->splitName(
                $googleUser->getName()
            );

            $requiresRegistrationOtp = SiteSetting::otpEnabled('registration');
            $user = User::create([
                'first_name' => $firstName,
                'middle_name' => null,
                'last_name' => $lastName,
                'email' => $email,

                // Password remains NOT NULL in the current users table.
                // Social-auth users never need to know this random value.
                'password' => bcrypt(Str::random(64)),

                'phone' => null,
                'role' => 'applicant',
                'status' => $requiresRegistrationOtp ? 'pending' : 'active',
                'google_id' => $googleId,
                'email_verified_at' => $requiresRegistrationOtp ? null : now(),
            ]);

            ApplicantProfile::create([
                'user_id' => $user->id,
                'profile_completion' => 10,
                'is_searchable' => true,
            ]);

            return $user;
        });

        /*
         * Do not allow Google OAuth to bypass account suspension/inactivity.
         */
        if ($user->needsRegistrationOtp()) {
            return $otp->start($request, $user, true);
        }

        if ($user->status !== 'active') {
            return redirect()
                ->route('login')
                ->withErrors([
                    'google' => 'Your account is not active. Please contact support.',
                ]);
        }

        return ! $user->wasRecentlyCreated && SiteSetting::otpEnabled('login')
            ? $otp->start($request, $user, true)
            : PortalSignIn::complete($request, $user, true);
    }

    private function fillMissingGoogleName(
        User $user,
        ?string $fullName
    ): void {
        if (! $fullName) {
            return;
        }

        [$firstName, $lastName] = $this->splitName($fullName);

        if (! $user->first_name) {
            $user->first_name = $firstName;
        }

        if (! $user->last_name) {
            $user->last_name = $lastName;
        }
    }

    private function splitName(?string $fullName): array
    {
        $fullName = trim((string) $fullName);

        if ($fullName === '') {
            return ['Google', 'Applicant'];
        }

        $parts = preg_split('/\s+/', $fullName) ?: [];

        $firstName = array_shift($parts) ?: 'Google';
        $lastName = trim(implode(' ', $parts));

        return [
            mb_substr($firstName, 0, 100),
            mb_substr(
                $lastName !== '' ? $lastName : 'Applicant',
                0,
                100
            ),
        ];
    }
}
