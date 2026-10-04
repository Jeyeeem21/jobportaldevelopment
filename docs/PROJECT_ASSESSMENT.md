# Job portal assessment — October 4, 2026

The public site and the Applicant, Employer, and Admin portals were reviewed through source inspection, Laravel HTTP tests, populated test records, and browser checks. Confirmed defects were fixed in the working tree. This is not a claim that every production integration or every possible workflow has been verified.

## Changes made

### Public links and admin-to-frontend connections

- Homepage company links now use actual active companies instead of placeholder brands and `#` links.
- Homepage categories now use admin-managed categories and their slugs. The old links sent category names to a filter that expected slugs.
- Homepage statistics now query real applicant, hiring-company, published-job, and hired-application records.
- Career article cards now open short guides. Terms and Privacy links open real pages whose content can be edited under Admin → Site Settings → Terms & Privacy.
- Newsletter forms that had no submission handler were replaced with working job-browsing links. An email subscription service is still a future feature.
- Mobile registration links and homepage profile CTAs respect registration availability. The registration form respects role availability and the configured password length.
- Public layouts now read SEO keywords, Open Graph image, default description, and analytics settings.
- Public page titles and authentication branding now use the configured site name; authentication branding also uses the configured logo/tagline.
- Settings cache entries no longer retain the first caller's fallback value; saving a setting invalidates both old and new cache keys. Empty nullable settings use their fallback.
- Contact emails and social link protocols now receive appropriate validation.

### Applicant

- Removed malformed table markup from Skill dropdowns, Resume cards, and Saved Job cards.
- Restored resume pagination and displayed the configured upload limit.
- Saved jobs omit deleted or unavailable jobs; saving an unavailable job is rejected.
- Applications reject expired posts and accept submissions through the end of the application deadline date.
- Application buttons respect the admin application availability setting.
- Added Recommended Jobs to navigation.
- Same-day seminar registration remains open until the seminar start time, subject to its registration deadline and capacity.

### Employer

- Talent search now applies backend name/headline and skill filters. Skill filters require the applicant's skills to be public.
- Job updates respect company verification requirements. Content changes return jobs to moderation when approval is required.
- Resubmitting when approval is disabled records an approval timestamp correctly.
- Publishing a draft assigns the configured expiry date.
- Job and company URLs remain stable after title/name changes.
- Duplicate skill selections are rejected instead of causing a database constraint failure.

### Admin and shared behavior

- Maintenance middleware runs in the web stack, where routes and authenticated sessions are available. Both login GET and POST remain available, and active admins can access their dashboard during maintenance.
- Existing authenticated sessions are blocked after an account is suspended or deactivated; logout remains available.
- Admins cannot remove their own admin role or deactivate their own account.
- Fixed the Education model's table name and malformed Education lookup and Talent Search dropdowns.
- Added Education records and Talent Search to admin navigation.
- Marked four unsupported settings as unavailable: required email verification, admin email on new employer, admin email on new job, and employer email on job approval. Their existing stored values are preserved when other settings are saved.
- Local table sorting now rearranges rows rather than only changing the selected page.
- Google applicant creation stores its Google ID, respects registration switches, and reports account-link errors through validation instead of an uncaught exception.

### Mobile

- Public navigation includes Seminars and respects the registration switch.
- Long site names/taglines are constrained in the navigation header.
- Notification panels use a viewport-aligned position on small screens.
- Portal menu buttons have accessible labels.
- Fixed company search fields and cards overflowing at 320 pixels.
- Representative public, Applicant, Employer, and Admin screens were inspected at mobile sizes; representative portal screens were also checked at tablet and desktop sizes. See the verification limits below.

## Verification

Final results: **14 tests passed, 554 assertions**. The production frontend build, Blade compilation, changed tracked PHP syntax checks, and Git whitespace check passed.

The regression suite checks named Blade route references, controller action existence, public pages, all main portal index/form screens, settings groups, lookups, populated detail pages, and selected workflows. It covers:

- Applicant resume display/download, skills, saved jobs, application creation/submission/details/success.
- Employer job details/edit/skills and applicant details, job moderation/resubmission, stable job slugs, talent filtering and skill privacy.
- Admin user/company/job/talent details, admin-posted application details, settings updates reaching homepage/legal pages.
- Seminar public details, same-day registration, capacity enforcement, ownership restrictions, cancellation, and admin details/edit/attendance/certificate configuration.
- Guest and role restrictions, suspended sessions, maintenance login, setting cache invalidation, registration availability, and expired jobs.

Tests use a separate in-memory SQLite database and fake mail/storage. They do not alter the project's normal database or send email.

The existing SQLite test configuration required two repairs: supplying the installed PHP SQLite extensions for the test process and skipping the MySQL/PostgreSQL full-text index on SQLite. The normal MySQL full-text index is retained.

Run tests on this Windows PHP installation:

```powershell
php -d extension=pdo_sqlite -d extension=sqlite3 vendor/phpunit/phpunit/phpunit
```

The frontend production build and Blade compilation were also checked. Use `npm.cmd run build` and `php artisan view:cache` to repeat those checks.

For visual checks of portal pages, generated HTML from isolated test records was served locally. These previews use the real Blade templates and built CSS/JavaScript, but their form submissions were not used. Public pages were inspected through the running Laravel app.

Representative portal viewport widths checked: 320, 375, 768, and 1280 pixels. No document-wide horizontal overflow was observed in those checks; wide tables retain their own horizontal scrolling. Sidebar opening/closing was exercised. This is representative responsive coverage, not a visual inspection of every screen at every size.

## Remaining gaps and decisions

1. **Terms and Privacy content:** The administrator must supply the site's approved documents in the new Legal settings. Blank documents explicitly state that content is unavailable. No legal policy was invented.
2. **Email verification and three email notification features:** The four settings listed above have no delivery/enforcement implementation and are visibly unavailable. They need separate workflows before enabling them.
3. **Admin application scope:** The current application module intentionally lists applications only for admin-posted jobs; employer-posted applications return 404 there. Employer applications remain visible to their company. Decide whether Admin should manage every company's applications before widening this scope.
4. **Newsletter:** There is no subscriber persistence, delivery, or unsubscribe workflow. The nonfunctional forms were removed; adding a real service remains separate work.
5. **Applicant experience and education editing:** Models and employer talent displays exist, but there are no dedicated applicant CRUD routes/controllers for these records. Consider adding those modules to complete the applicant profile workflow.
6. **Interview and offer details:** Status changes and notification services exist, but the employer status request only accepts status, notes, remarks, and rejection reason. A dedicated schedule/offer detail workflow needs further definition.
7. **Integration verification:** Actual SMTP delivery, queue workers, Google OAuth with a real account, production HTTPS/proxy behavior, and generated certificate/report PDF and Excel exports were not exercised end to end.
8. **Scale and concurrency:** Several list modules fetch every matching record and paginate only in the browser. Large datasets, simultaneous applications/registrations, and full production-load behavior need further testing.

Changes remain local and reviewable. No deployment or commit was made.
