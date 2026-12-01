<?php

use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Applicant\JobController as ApplicantJobController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\LoginOtpController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\DashboardRedirectController;
use App\Http\Controllers\Public\CategoryController;
use App\Http\Controllers\Public\CompanyController;
use App\Http\Controllers\Public\JobController;
use App\Http\Controllers\Public\ResourceController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Applicant\ApplicationController;
use App\Http\Controllers\Applicant\DashboardController as ApplicantDashboardController;
use App\Http\Controllers\Applicant\ProfileController;
use App\Http\Controllers\Applicant\ResumeController;
use App\Http\Controllers\Applicant\SavedJobController;
use App\Http\Controllers\Applicant\SettingsController;

use App\Http\Controllers\Employer\ApplicantController;
use App\Http\Controllers\Employer\CompanyController as EmployerCompanyController;
use App\Http\Controllers\Employer\DashboardController as EmployerDashboardController;
use App\Http\Controllers\Employer\JobController as EmployerJobController;
use App\Http\Controllers\Employer\ProfileController as EmployerProfileController;
use App\Http\Controllers\Employer\SettingsController as EmployerSettingsController;

use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\ApplicationController as AdminApplicationController;
use App\Http\Controllers\Admin\CompanyController as AdminCompanyController;
use App\Http\Controllers\Admin\JobController as AdminJobController;
use App\Http\Controllers\Admin\JobCreateController;
use App\Http\Controllers\Admin\ProfileController as AdminProfileController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\LookupController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Applicant\JobApplicationController;
use App\Http\Controllers\Auth\ForgotPasswordOtpController;

use App\Http\Controllers\HomeController;

use App\Http\Controllers\Admin\SeminarController as AdminSeminarController;
use App\Http\Controllers\Applicant\SeminarRegistrationController;
use App\Http\Controllers\Public\SeminarController as PublicSeminarController;

use App\Http\Controllers\Admin\SeminarCertificateController as AdminSeminarCertificateController;
use App\Http\Controllers\Applicant\SeminarCertificateController as ApplicantSeminarCertificateController;
use App\Http\Controllers\Public\CertificateVerificationController;


use App\Http\Controllers\Applicant\SkillController as ApplicantSkillController;
use App\Http\Controllers\Applicant\RecommendedJobController;
use App\Http\Controllers\Employer\JobSkillController;
use App\Http\Controllers\Auth\GoogleAuthController;
use App\Http\Controllers\Employer\TalentSearchController as EmployerTalentSearchController;
use App\Http\Controllers\Admin\TalentSearchController as AdminTalentSearchController;
use App\Http\Controllers\TalentResumeController;
use App\Http\Controllers\ResumeDownloadController;

Route::middleware('auth')->group(function () {
    Route::get('/messages', [\App\Http\Controllers\ApplicationMessageController::class, 'index'])->name('messages.index');
    Route::get('/messages/{application}', [\App\Http\Controllers\ApplicationMessageController::class, 'show'])->name('messages.show');
    Route::post('/messages/{application}', [\App\Http\Controllers\ApplicationMessageController::class, 'store'])->middleware('throttle:30,1')->name('messages.store');
    Route::post('/notifications/{notification}/read', [NotificationController::class, 'read'])
        ->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'readAll'])
        ->name('notifications.read-all');
});

Route::middleware('guest')->group(function () {

    Route::get(
        '/auth/google',
        [GoogleAuthController::class, 'redirect']
    )->name('auth.google.redirect');

    Route::get(
        '/auth/google/callback',
        [GoogleAuthController::class, 'callback']
    )->name('auth.google.callback');

});
Route::get(
    '/certificates/verify/{certificateNumber}',
    [CertificateVerificationController::class, 'show']
)->name('certificates.verify');

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/terms', [ResourceController::class, 'terms'])->name('terms');
Route::get('/privacy', [ResourceController::class, 'privacy'])->name('privacy');

/*
|--------------------------------------------------------------------------
| Public Job Pages
|--------------------------------------------------------------------------
*/

Route::get('/jobs', [JobController::class, 'index'])
    ->name('jobs.index');

Route::post('/jobs/voice-search', [JobController::class, 'voiceSearch'])
    ->name('jobs.voice-search');

Route::get('/jobs/featured', [JobController::class, 'featured'])
    ->name('jobs.featured');

Route::get('/jobs/remote', [JobController::class, 'remote'])
    ->name('jobs.remote');

Route::get('/jobs/{job:slug}', [JobController::class, 'show'])
    ->name('jobs.show');

Route::get('/seminars', [PublicSeminarController::class, 'index'])
    ->name('seminars.index');

Route::get('/seminars/{seminar}', [PublicSeminarController::class, 'show'])
    ->name('seminars.show');

/*
|--------------------------------------------------------------------------
| Public Company and Category Pages
|--------------------------------------------------------------------------
*/

Route::get('/categories', [CategoryController::class, 'index'])
    ->name('categories.index');

Route::get('/companies', [CompanyController::class, 'index'])
    ->name('companies.index');

Route::get('/companies/{company:slug}', [CompanyController::class, 'show'])
    ->name('companies.show');

/*
|--------------------------------------------------------------------------
| Career Resource Pages
|--------------------------------------------------------------------------
*/

Route::prefix('resources')
    ->name('resources.')
    ->controller(ResourceController::class)
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/resume-guide', 'resumeGuide')->name('resume-guide');
        Route::get('/interview-tips', 'interviewTips')->name('interview-tips');
        Route::get('/articles/{slug}', 'article')->name('article');
    });

/*
|--------------------------------------------------------------------------
| Authentication
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');

    Route::post('/login', [AuthenticatedSessionController::class, 'store'])
        ->middleware('throttle:login')
        ->name('login.store');
    Route::get('/login/verify', [LoginOtpController::class, 'show'])->name('login.otp');
    Route::post('/login/verify', [LoginOtpController::class, 'verify'])
        ->middleware('throttle:10,1')->name('login.otp.verify');
    Route::post('/login/verify/resend', [LoginOtpController::class, 'resend'])
        ->middleware('throttle:10,1')->name('login.otp.resend');

    Route::get('/register', [RegisteredUserController::class, 'create'])
        ->name('register');

    Route::post('/register', [RegisteredUserController::class, 'store'])
        ->middleware('throttle:register')
        ->name('register.store');
});

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardRedirectController::class)
        ->name('dashboard');
    Route::get('/talent-resumes/{resume}/download', [ResumeDownloadController::class, 'talent'])
        ->name('talents.resumes.download');
    Route::get('/application-resumes/{application}/download', [ResumeDownloadController::class, 'application'])
        ->name('applications.resumes.download');
    Route::get('/application-resumes/{application}/view', [ResumeDownloadController::class, 'viewApplication'])
        ->name('applications.resumes.view');
    Route::get('/application-resumes/{application}/preview', [ResumeDownloadController::class, 'previewApplication'])
        ->name('applications.resumes.preview');

    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');

    Route::prefix('admin')
        ->name('admin.')
        ->middleware(['auth', 'role:admin'])
        ->group(function () {
            Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
            Route::get('/talents', [AdminTalentSearchController::class, 'index'])->name('talents.index');
            Route::get('/talents/{applicant}', [AdminTalentSearchController::class, 'show'])->name('talents.show');

            // Community Impact Reports
            Route::prefix('reports')->name('reports.')->group(function () {
                Route::get('/', [ReportController::class, 'index'])->name('index');
                Route::get('/companies', [ReportController::class, 'companies'])->name('companies');
                Route::get('/youth', [ReportController::class, 'youth'])->name('youth');
                Route::get('/jobs', [ReportController::class, 'jobs'])->name('jobs');
                Route::get('/seminars', [ReportController::class, 'seminars'])->name('seminars');
                Route::get('/export/excel', [ReportController::class, 'exportExcel'])->name('export.excel');
                Route::get('/export/pdf', [ReportController::class, 'exportPdf'])->name('export.pdf');
            });

            Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
            Route::get('/users/{user}', [AdminUserController::class, 'show'])->name('users.show');
            Route::put('/users/{user}', [AdminUserController::class, 'update'])->name('users.update');
            Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');

            Route::get('/companies', [AdminCompanyController::class, 'index'])->name('companies.index');
            Route::get('/companies/create', [AdminCompanyController::class, 'create'])->name('companies.create');
            Route::post('/companies', [AdminCompanyController::class, 'store'])->name('companies.store');
            Route::get('/companies/{company}/edit', [AdminCompanyController::class, 'edit'])->name('companies.edit');
            Route::put('/companies/{company}', [AdminCompanyController::class, 'update'])->name('companies.update');
            Route::get('/companies/{company}', [AdminCompanyController::class, 'show'])->name('companies.show');
            Route::patch('/companies/{company}/status', [AdminCompanyController::class, 'updateStatus'])->name('companies.status');
            Route::delete('/companies/{company}', [AdminCompanyController::class, 'destroy'])->name('companies.destroy');

            Route::post(
                'companies/quick-store',
                [AdminCompanyController::class, 'store']
            )->name('companies.quick-store');

            Route::get(
                '/jobs',
                [AdminJobController::class, 'index']
            )->name('jobs.index');


            Route::get(
                '/jobs/create',
                [JobCreateController::class, 'create']
            )->name('jobs.create');


            Route::post(
                '/jobs',
                [JobCreateController::class, 'store']
            )->name('jobs.store');
            Route::post('/jobs/skills/quick-store', \App\Http\Controllers\JobSkillCatalogController::class)
                ->middleware('throttle:20,1')->name('jobs.skills.quick-store');


            Route::get(
                '/jobs/{job}',
                [AdminJobController::class, 'show']
            )->name('jobs.show');


            Route::patch(
                '/jobs/{job}/approval',
                [AdminJobController::class, 'updateApproval']
            )->name('jobs.approval');

            Route::get('/applications', [AdminApplicationController::class, 'index'])->name('applications.index');
            Route::patch('/jobs/{job}/reopen', [AdminJobController::class, 'reopen'])->name('jobs.reopen');
            Route::delete('/jobs/{job}', [AdminJobController::class, 'destroy'])->name('jobs.destroy');
            Route::get('/applications/{application}', [AdminApplicationController::class, 'show'])->name('applications.show');
            Route::patch('/applications/{application}/status', [AdminApplicationController::class, 'updateStatus'])->name('applications.status');

            Route::get('/settings/{group}', [AdminSettingController::class, 'edit'])->name('settings.edit');
            Route::put('/settings/{group}', [AdminSettingController::class, 'update'])->name('settings.update');

            Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('activities.index');

            Route::get('/profile', [AdminProfileController::class, 'edit'])->name('profile.edit');
            Route::put('/profile', [AdminProfileController::class, 'update'])->name('profile.update');
            Route::put('/profile/password', [AdminProfileController::class, 'updatePassword'])->name('profile.password');
            Route::get('/lookups/{type}', [LookupController::class, 'index'])
                ->name('lookups.index');

            Route::post('/lookups/{type}', [LookupController::class, 'store'])
                ->name('lookups.store');

            Route::put('/lookups/{type}/{id}', [LookupController::class, 'update'])
                ->name('lookups.update');

            Route::delete('/lookups/{type}/{id}', [LookupController::class, 'destroy'])
                ->name('lookups.destroy');
            Route::resource('seminars', AdminSeminarController::class);
            Route::get('/seminars/{seminar}/attendance', [AdminSeminarController::class, 'attendance'])
                ->name('seminars.attendance');
            Route::get('/seminars/{seminar}/attendance/excel', [AdminSeminarController::class, 'attendanceExcel'])
                ->name('seminars.attendance.excel');
            Route::get('/seminars/{seminar}/attendance/pdf', [AdminSeminarController::class, 'attendancePdf'])
                ->name('seminars.attendance.pdf');

            Route::patch(
                '/seminars/{seminar}/registrations/{registration}/status',
                [AdminSeminarController::class, 'updateRegistrationStatus']
            )->name('seminars.registrations.status');
            Route::get('/seminars/{seminar}/certificate',[AdminSeminarCertificateController::class,'edit'])->name('seminars.certificates.edit');
            Route::put('/seminars/{seminar}/certificate',[AdminSeminarCertificateController::class,'update'])->name('seminars.certificates.update');
            Route::post('/seminars/{seminar}/certificate/generate-missing',[AdminSeminarCertificateController::class,'generateMissing'])->name('seminars.certificates.generate-missing');
            Route::post('/seminars/{seminar}/certificate/regenerate-all',[AdminSeminarCertificateController::class,'regenerateAll'])->name('seminars.certificates.regenerate-all');
            Route::post('/seminars/{seminar}/certificate/email-unsent',[AdminSeminarCertificateController::class,'emailUnsent'])->name('seminars.certificates.email-unsent');
            Route::post('/seminars/{seminar}/certificate/retry-failed',[AdminSeminarCertificateController::class,'retryFailed'])->name('seminars.certificates.retry-failed');
            Route::get('/certificates/verify/{certificateNumber}',[CertificateVerificationController::class,'show'])->name('certificates.verify');


        });


        Route::prefix('employer')
        ->name('employer.')
        ->middleware(['auth', 'role:employer'])
        ->group(function () {
            Route::get('/dashboard', [EmployerDashboardController::class, 'index'])
                ->name('dashboard');
            Route::get('/talents', [EmployerTalentSearchController::class, 'index'])->name('talents.index');
            Route::get('/talents/{applicant}', [EmployerTalentSearchController::class, 'show'])->name('talents.show');

            Route::get('/company', [EmployerCompanyController::class, 'edit'])
                ->name('company.edit');
            Route::put('/company', [EmployerCompanyController::class, 'save'])
                ->name('company.save');

            Route::resource('jobs', EmployerJobController::class);
            Route::post('/jobs/skills/quick-store', \App\Http\Controllers\JobSkillCatalogController::class)
                ->middleware('throttle:20,1')->name('jobs.skills.quick-store');

            Route::get('/applicants', [ApplicantController::class, 'index'])
                ->name('applicants.index');
            Route::delete('/applicants/{application}', [ApplicantController::class, 'destroy'])->name('applicants.destroy');
            Route::get('/applicants/{application}', [ApplicantController::class, 'show'])
                ->name('applicants.show');
            Route::patch('/applicants/{application}/status', [ApplicantController::class, 'updateStatus'])
                ->name('applicants.status');

            Route::get('/profile', [EmployerProfileController::class, 'edit'])
                ->name('profile.edit');
            Route::put('/profile', [EmployerProfileController::class, 'update'])
                ->name('profile.update');

            Route::get('/settings', [EmployerSettingsController::class, 'edit'])
                ->name('settings.edit');
            Route::put('/settings/password', [EmployerSettingsController::class, 'updatePassword'])
                ->name('settings.password');
            Route::get('/jobs/{job}/skills',[JobSkillController::class,'edit'])->name('jobs.skills.edit');
            Route::put('/jobs/{job}/skills',[JobSkillController::class,'update'])->name('jobs.skills.update');
        });

    Route::prefix('applicant')
        ->name('applicant.')
        ->middleware(['auth', 'role:applicant'])
        ->group(function () {
            Route::get('/dashboard', [ApplicantDashboardController::class, 'index'])
                ->name('dashboard');

            Route::get('/jobs', [ApplicantJobController::class, 'index'])
                ->name('jobs.index');

            Route::post('/jobs/voice-search', [JobController::class, 'voiceSearch'])
                ->name('jobs.voice-search');

            Route::get('/profile', [ProfileController::class, 'edit'])
                ->name('profile.edit');
            Route::put('/profile', [ProfileController::class, 'update'])
                ->name('profile.update');

            Route::get('/resumes', [ResumeController::class, 'index'])
                ->name('resumes.index');
            Route::post('/resumes', [ResumeController::class, 'store'])
                ->name('resumes.store');
            Route::get('/resumes/{resume}/download', [ResumeDownloadController::class, 'own'])
                ->name('resumes.download');
            Route::get('/resumes/{resume}/view', [ResumeDownloadController::class, 'view'])->name('resumes.view');
            Route::get('/resumes/{resume}/preview', [ResumeDownloadController::class, 'preview'])->name('resumes.preview');
            Route::patch('/resumes/{resume}/default', [ResumeController::class, 'setDefault'])
                ->name('resumes.default');
            Route::delete('/resumes/{resume}', [ResumeController::class, 'destroy'])
                ->name('resumes.destroy');

            Route::get('/applications', [ApplicationController::class, 'index'])
                ->name('applications.index');
            Route::get('/applications/{application}', [ApplicationController::class, 'show'])
                ->name('applications.show');
            Route::delete('/applications/{application}', [ApplicationController::class, 'destroy'])->name('applications.destroy');

            Route::get('/saved-jobs', [SavedJobController::class, 'index'])
                ->name('saved-jobs.index');
            Route::post('/saved-jobs/{job}', [SavedJobController::class, 'store'])
                ->name('saved-jobs.store');
            Route::delete('/saved-jobs/{savedJob}', [SavedJobController::class, 'destroy'])
                ->name('saved-jobs.destroy');

            Route::get('/settings', [SettingsController::class, 'edit'])
                ->name('settings.edit');
            Route::put('/settings/password', [SettingsController::class, 'updatePassword'])
                ->name('settings.password');
            Route::put('/settings/visibility', [SettingsController::class, 'updateVisibility'])
                ->name('settings.visibility');
            Route::get(
                '/jobs/{job}/apply',
                [JobApplicationController::class, 'create']
            )->name('jobs.apply.create');

            Route::post(
                '/jobs/{job}/apply',
                [JobApplicationController::class, 'store']
            )->name('jobs.apply.store');

            Route::get(
                '/applications/{application}/success',
                [JobApplicationController::class, 'success']
            )->name('applications.success');
            Route::get(
                '/seminars',
                [SeminarRegistrationController::class, 'index']
            )->name('seminars.index');

            Route::post(
                '/seminars/{seminar}/register',
                [SeminarRegistrationController::class, 'store']
            )->name('seminars.register');

            Route::get(
                '/seminar-registrations/{registration}',
                [SeminarRegistrationController::class, 'show']
            )->name('seminars.show');

            Route::patch(
                '/seminar-registrations/{registration}/cancel',
                [SeminarRegistrationController::class, 'cancel']
            )->name('seminars.cancel');
            Route::get('/seminar-registrations/{registration}/certificate',[ApplicantSeminarCertificateController::class,'download'])->name('seminars.certificate.download');
            Route::get('/skills',[ApplicantSkillController::class,'index'])->name('skills.index');
            Route::post('/skills',[ApplicantSkillController::class,'store'])->name('skills.store');
            Route::delete('/skills/{applicantSkill}',[ApplicantSkillController::class,'destroy'])->name('skills.destroy');
            Route::get('/recommended-jobs',[RecommendedJobController::class,'index'])->name('jobs.recommended');
        });
        
});

Route::middleware('guest')->group(function () {
    Route::get('/forgot-password', [ForgotPasswordOtpController::class, 'showEmailForm'])
        ->name('password.request');

    Route::post('/forgot-password/send-otp', [ForgotPasswordOtpController::class, 'sendOtp'])
        ->name('password.otp.send');

    Route::get('/forgot-password/verify-otp', [ForgotPasswordOtpController::class, 'showVerifyForm'])
        ->name('password.otp.verify.form');

    Route::post('/forgot-password/verify-otp', [ForgotPasswordOtpController::class, 'verifyOtp'])
        ->name('password.otp.verify');

    Route::post('/forgot-password/resend-otp', [ForgotPasswordOtpController::class, 'resendOtp'])
        ->name('password.otp.resend');

    Route::get('/forgot-password/reset', [ForgotPasswordOtpController::class, 'showResetForm'])
        ->name('password.otp.reset.form');

    Route::post('/forgot-password/reset', [ForgotPasswordOtpController::class, 'resetPassword'])
        ->name('password.otp.reset');
});
