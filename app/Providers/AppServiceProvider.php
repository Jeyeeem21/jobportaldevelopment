<?php

namespace App\Providers;

use App\Models\SiteSetting;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        try {
            $site = [
                'name' => SiteSetting::getValue('site_name', config('app.name', 'JobPortal')),
                'tagline' => SiteSetting::getValue('site_tagline', 'Find Opportunities. Build Futures.'),
                'description' => SiteSetting::getValue('site_description', 'Find jobs, connect with employers, and build your career.'),
                'logo' => SiteSetting::getValue('site_logo'),
                'favicon' => SiteSetting::getValue('site_favicon'),
                'currency' => SiteSetting::getValue('default_currency', 'PHP'),
                'contact_email' => SiteSetting::getValue('contact_email'),
                'support_email' => SiteSetting::getValue('support_email'),
                'contact_phone' => SiteSetting::getValue('contact_phone'),
                'office_address' => SiteSetting::getValue('office_address'),
                'office_hours' => SiteSetting::getValue('office_hours'),
                'facebook_url' => SiteSetting::getValue('facebook_url'),
                'linkedin_url' => SiteSetting::getValue('linkedin_url'),
                'instagram_url' => SiteSetting::getValue('instagram_url'),
                'youtube_url' => SiteSetting::getValue('youtube_url'),
                'x_url' => SiteSetting::getValue('x_url'),
            ];
            View::share('siteSettings', $site);
            config([
                'app.name' => $site['name'],
                'app.timezone' => SiteSetting::getValue('timezone', config('app.timezone', 'Asia/Manila')),
                'mail.from.name' => SiteSetting::getValue('mail_from_name', config('mail.from.name')),
                'mail.from.address' => SiteSetting::getValue('mail_from_address', config('mail.from.address')),
            ]);
            date_default_timezone_set((string) config('app.timezone'));
            if (SiteSetting::getValue('force_https', false) && app()->environment('production')) URL::forceScheme('https');
        } catch (\Throwable) {
            View::share('siteSettings', ['name' => config('app.name', 'JobPortal'), 'tagline' => '', 'description' => '', 'logo' => null, 'favicon' => null, 'currency' => 'PHP']);
        }

        RateLimiter::for('login', fn (Request $request) => Limit::perMinute(max(1, (int) SiteSetting::getValue('login_max_attempts', 5)))->by(strtolower((string) $request->input('email')).'|'.$request->ip()));
        RateLimiter::for('register', fn (Request $request) => Limit::perMinute(5)->by($request->ip()));

        View::composer('layouts.auth', function ($view) {
            $view->with('authStats', [
                'jobs' => \App\Models\Job::published()->count(),
                'employers' => \App\Models\User::where('role', 'employer')->where('status', 'active')->count(),
                'hires' => \App\Models\JobApplication::where('status', 'hired')->count(),
            ]);
        });

        View::composer('components.public-job-card', function ($view) {
            $user = auth()->user();
            if (! $user?->isApplicant()) return;
            $user->loadMissing('savedJobs');
            $view->with('isSaved', $user->savedJobs->contains('job_id', $view->getData()['job']->id));
        });
    }
}
