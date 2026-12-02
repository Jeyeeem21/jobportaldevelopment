<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PortalSignIn
{
    public static function complete(Request $request, User $user, bool $remember): RedirectResponse
    {
        $request->session()->forget('login_challenge');
        Auth::guard('web')->login($user, $remember);
        $request->session()->regenerate(true);
        $user->forceFill(['last_login_at' => now()])->save();

        return redirect()->intended(match ($user->role) {
            'admin' => route('admin.dashboard'),
            'employer' => route('employer.dashboard'),
            default => route('applicant.dashboard'),
        });
    }
}
