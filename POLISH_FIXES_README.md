# Job Portal Production Polish Patch

Source: uploaded jobportal(1).zip + job_db (1).sql (Sep 25, 2026).

Fixed:
- Employer job location now validates/saves text `jobs.location`; invalid Job city eager loads removed.
- Employer job title changes correctly reset approval when approval is required.
- Job posting and approval settings are enforced.
- Applicant My Applications invalid relationship/table ordering fixed.
- Saved Jobs invalid `job.location` relationship fixed.
- Applicant Dashboard invalid Job city eager load fixed.
- Advanced job-skill schema migration added for weight/proficiency/min years and matching compatibility improved.
- Google Applicant login now always creates missing ApplicantProfile.
- New resumes use private local storage.
- Resume downloads now pass through authorized controllers.
- Resumes attached to applications cannot be deleted.
- Seminar last-slot race protected with DB row lock.
- Unknown roles no longer fall through to Applicant dashboard.
- Registration settings and password minimum setting are enforced.
- Login attempt/lockout settings are used.
- Education lookup registered in Admin LookupController.

## Required commands

```bash
php artisan migrate
php artisan resumes:privatize --dry-run
php artisan resumes:privatize
php artisan optimize:clear
npm run build
```

## Existing resume files
New uploads are private. Existing resume files already under `storage/app/public/resumes` are still served only through controlled routes in the updated UI, but the old physical public files remain reachable if somebody already knows their direct `/storage/...` URL. Run `php artisan resumes:privatize --dry-run` first, then `php artisan resumes:privatize`. The included command moves legacy public resume files to the private local disk and removes their old public copies while keeping the same database `file_path` values.

## Runtime tests still required
SMTP/queue worker, Google OAuth callback, fresh migration, concurrent application clicks, certificate PDF/email, report exports.
