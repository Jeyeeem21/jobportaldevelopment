<?php

namespace App\Http\Middleware;

use App\Models\SiteSetting;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApplySiteSettings
{
    public function handle(Request $request, Closure $next): Response
    {
        abort_if($request->user() && ($request->user()->status !== 'active' || $request->user()->trashed()) && ! $request->routeIs('logout'), 403, 'Your account is not active. Please contact support.');
        /*
        |--------------------------------------------------------------------------
        | Force HTTPS
        |--------------------------------------------------------------------------
        */
        if (
            SiteSetting::getValue('force_https', false) &&
            ! $request->secure() &&
            app()->environment('production')
        ) {
            return redirect()->secure($request->getRequestUri(), 301);
        }

        /*
        |--------------------------------------------------------------------------
        | Session Lifetime
        |--------------------------------------------------------------------------
        */
        config([
            'session.lifetime' => max(
                1,
                (int) SiteSetting::getValue(
                    'session_lifetime_minutes',
                    120
                )
            ),
        ]);

        /*
        |--------------------------------------------------------------------------
        | Maintenance Mode
        |--------------------------------------------------------------------------
        */
        $maintenanceEnabled = (bool) SiteSetting::getValue(
            'maintenance_enabled',
            false
        );

        if ($maintenanceEnabled) {
            $user = $request->user();

            /*
             * Admins must ALWAYS be able to access the system.
             *
             * This allows an Admin to:
             * - Login
             * - Open the Admin dashboard
             * - Open General Settings
             * - Disable Maintenance Mode
             */
            if ($user?->isAdmin()) {
                return $next($request);
            }

            /*
             * Never block Admin routes.
             *
             * Important especially when the Admin is not logged in yet,
             * because the Admin login page must remain accessible.
             */
            if ($request->routeIs('admin.*')) {
                return $next($request);
            }

            /*
             * Keep authentication routes available.
             *
             * This prevents maintenance mode from interfering with
             * logout and other authentication operations.
             */
            if ($request->routeIs('login', 'login.store', 'logout')) {
                return $next($request);
            }

            /*
             * Allowed IP addresses can bypass maintenance mode.
             */
            $allowedIps = collect(
                preg_split(
                    '/[\s,]+/',
                    (string) SiteSetting::getValue(
                        'maintenance_allowed_ips',
                        ''
                    ),
                    -1,
                    PREG_SPLIT_NO_EMPTY
                )
            );

            if ($allowedIps->contains($request->ip())) {
                return $next($request);
            }

            /*
             * Everyone else sees the Maintenance page.
             *
             * This includes:
             * - Applicants
             * - Employers
             * - Public/Guest visitors
             */
            return response()->view(
                'maintenance',
                [
                    'title' => SiteSetting::getValue(
                        'maintenance_title',
                        'We’ll be back soon'
                    ),

                    'message' => SiteSetting::getValue(
                        'maintenance_message',
                        'The site is temporarily unavailable while maintenance is in progress.'
                    ),
                ],
                503
            );
        }

        return $next($request);
    }
}
