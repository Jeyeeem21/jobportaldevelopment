# Client review fixes

The required changes from the client review are implemented in this checkout. The new database columns still need deployment to the application database. Local MySQL was unavailable during verification, so database tests ran in isolated SQLite databases.

| Review point | Result |
| --- | --- |
| Automatic search and filters | GET search forms submit after a short typing delay; dropdowns and filter checkboxes submit on change. Search input focus is restored after navigation. |
| Sidebar position | Each role's sidebar scroll position is retained between page visits; scrolling inside the sidebar does not scroll the content behind it. |
| Mobile job search | Job-card company names and filter columns can shrink correctly. Form controls and content fit narrow viewports. |
| Profile completion | Completion is calculated from editable profile fields, including zero years of experience. Hidden city/country fields and an optional avatar no longer prevent 100%. |
| Address progress | An entered address checks the dashboard address item without requiring a hidden city selector. |
| About heading | Applicant Professional Profile is renamed About. |
| One matching skill | The Applicant recommendation page and dashboard include jobs sharing at least one skill, even below the old score thresholds. The public job list uses the same eligibility rule for its personalized section. Published, approved, active-company, expiry and application-deadline restrictions still apply. |
| Save job feedback | Saving from public job cards shades the bookmark without a reload and retains the state on later visits. Repeated saves do not create duplicates. |
| Other information | Birth date, derived age, gender, civil status and nationality are available on the Applicant profile. Age is calculated rather than stored. |
| Duplicate Post a Job | The Employer header shortcut is removed; the dashboard action remains. |
| Interview scheduling | Selecting Interview reveals a date/time picker and Online or Face to Face options. A meeting URL or address is required as appropriate. The schedule is stored, shown to the Applicant and Employer, and passed to the existing email notification service when enabled. |
| Admin account editing | The backend and form allow Role and Status changes only. Applicant identity, contact and profile information are read-only. Self-demotion/deactivation protection remains. |
| Applicant verification information | Admin User Details displays personal details, About, location, work preferences, salaries, skills, experience, education, resume metadata and visibility settings. |
| Last login | Password sign-in already recorded the timestamp; Google sign-in now does too. Historical timestamps are not fabricated for accounts that have never recorded one. |
| Admin Applications | Monitoring includes employer and administrator job applications, with status filters and a visible empty state. |
| Additional filter errors | Qualified the Applicant and Employer application status columns to avoid ambiguous-column SQL errors after joins. |

The optional Applicant/Employer/Admin messaging feature is now included. Each application has a shared conversation for its applicant, the company's hiring team and administrators. Messages can be sent while the application is under review. History remains readable after a status change. Other applicants and companies cannot read or send messages in the conversation. All three sidebars include Messages, and application detail pages link to the relevant thread. In-app notifications, unread counts, search, and paginated history are included. Refresh the conversation to see new replies; this implementation does not require a websocket service.

Additional module checks found and fixed duplicate generated slugs in Admin lookups, invalid report dates causing server errors, and company onboarding failing when an Employer profile record was missing. Skill mutations also clear the loaded matching data immediately.

## Deployment

Start the configured database service, then run `php artisan migrate` and `npm run build` using the project's PHP and Node installations. The migrations add nullable civil-status/nationality and interview-schedule columns, application messages, and per-user read markers without replacing existing records. Clear or rebuild Blade caches after deployment.

## Verification

The regression suite covers empty and populated role modules, profile updates reaching 100%, low-score single-skill recommendations, saved-job persistence, both interview modes, invalid schedules, application ownership, Admin read-only identity data, application monitoring and password/Google login timestamps. It also exercises registration, OTP password recovery, all three roles' password updates, resume uploads/defaults/visibility, lookup CRUD, company onboarding, job creation/moderation/skills, report and attendance PDF/Excel exports, certificate generation/verification/download, and application messaging. Messaging checks include all three roles, unrelated-user denial, sender spoofing, notifications, unread markers, pagination, closed application statuses, escaped content and validation. Outbound email delivery uses a mail fake; actual SMTP delivery and live Google OAuth were not exercised.

Representative exported test pages were inspected in the browser at 320px and 375px mobile widths and at desktop width. Interview-mode controls and the Admin form's editable fields were checked in the browser. These previews used synthetic test records rather than live accounts.

After adding messaging and the expanded module checks, the full suite passed with 27 tests and 1,044 assertions (including preview-export assertions). The production asset build and Blade compilation passed. Applicant, Employer and Admin messaging previews were checked at 320px and 375px; the inbox and conversation composer fit the viewport. The configured MySQL service was still unavailable, so applying migrations and checking against that database remain pending.

## Job editing follow-up

The local database became available after the initial checks; migration status now confirms both client-review migrations have run. Read-only diagnosis found that job posting was disabled and two legacy jobs had no saved location. Existing-job edits now remain available while new postings are paused. Publishing a draft or reopening a closed job during that pause returns a form validation message instead of a 503 error. New job creation remains blocked by the setting.

The location field preserves the saved value and submitted values after validation errors. Legacy jobs without a saved location show a notice and use the company address as an explicitly labelled suggestion when available. The employer must confirm a location before saving; no historical location is invented or silently written. Admin job creation now also requires a location. Regression checks cover editing during the posting pause, location persistence, legacy suggestions, validation retries, and blocked republishing.
