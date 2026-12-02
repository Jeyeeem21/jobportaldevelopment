<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\ApplicantProfile;
use App\Models\EmployerProfile;
use App\Models\User;
use App\Models\SiteSetting;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use App\Support\PortalSignIn;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        abort_if(SiteSetting::getValue('registration_enabled', true) === false, 404);
        abort_unless(SiteSetting::getValue('allow_applicant_registration', true) || SiteSetting::getValue('allow_employer_registration', true), 404);
        return view('auth.register');
    }

    public function store(RegisterRequest $request, LoginOtpController $otp): RedirectResponse
    {
        abort_if(SiteSetting::getValue('registration_enabled', true) === false, 403, 'Registration is currently disabled.');
        abort_if($request->validated('role') === 'applicant' && SiteSetting::getValue('allow_applicant_registration', true) === false, 403, 'Applicant registration is currently disabled.');
        abort_if($request->validated('role') === 'employer' && SiteSetting::getValue('allow_employer_registration', true) === false, 403, 'Employer registration is currently disabled.');
        $requiresOtp = SiteSetting::otpEnabled('registration');
        $user = DB::transaction(function () use ($request, $requiresOtp): User {
            $user = User::create([
                'first_name' => $request->validated('first_name'),
                'middle_name' => $request->validated('middle_name'),
                'last_name' => $request->validated('last_name'),
                'email' => strtolower($request->validated('email')),
                'phone' => $request->validated('phone'),
                'password' => $request->validated('password'),
                'role' => $request->validated('role'),
                'status' => $requiresOtp ? 'pending' : 'active',
            ]);

            if ($user->role === 'employer') {
                EmployerProfile::create([
                    'user_id' => $user->id,
                    'position' => $request->validated('position'),
                    'is_primary_contact' => true,
                ]);
            } else {
                ApplicantProfile::create([
                    'user_id' => $user->id,
                    'headline' => $request->validated('headline'),
                    'profile_completion' => 15,
                    'is_searchable' => true,
                ]);
            }

            return $user;
        });

        if ($requiresOtp) {
            return $otp->start($request, $user, false);
        }

        event(new Registered($user));

        return PortalSignIn::complete($request, $user, false)
            ->with('success', 'Your account has been created successfully.');
    }
}
