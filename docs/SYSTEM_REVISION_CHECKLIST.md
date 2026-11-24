# Complete system revision checklist

The eight-page client PDF was checked against the current application. Existing fixes were retained and the additional requirements were implemented and tested. This checklist supersedes the earlier review wherever the complete PDF changes the requested behavior.

| PDF page | Requirement | Result and verification |
| --- | --- | --- |
| 1 | Automatic search and filtering | GET search fields submit after a typing delay; select/checkbox filters submit on change. Local table search updates immediately. |
| 1 | Keep sidebar position | Sidebar scroll position is retained per role, including the shared Messages routes. |
| 1 | Mobile layout | Job filters and cards fit narrow screens. The Applicant Find Job page was inspected at 375px with 12 job cards and no horizontal page overflow. |
| 2–3 | Complete Applicant profile reaches 100% | Completion counts editable profile fields. Existing tests verify 100%, zero years of experience, and the address check. Recommendations do not require 100% completion. |
| 2 | Other personal information | Birth date, derived age, gender, civil status, and nationality are available. |
| 3 | About Myself heading | Renamed to About Myself. |
| 3 | Separate resume View and Download | View opens a protected preview page. PDF uses inline viewing; DOCX has a text preview. A separate Download action returns the original file. Legacy DOC files and unreadable documents show a download option without automatic downloading. Original DOCX formatting/images are available in the download. |
| 4 | Recommend a job with one shared skill | Existing single-skill eligibility is retained. Ranking still uses match scores. |
| 4 | Recommendation pagination | Verified 14 matching jobs across pages of 12 and 2. |
| 4 | Application status filters | All eight statuses were exercised on Applicant, Employer, and Admin lists without server errors. |
| 4 | Applicant application delete | Confirmation is shown. Removal affects only the Applicant list/dashboard; Employer and Admin records remain intact. Reopening an existing application through Apply restores its Applicant history entry. |
| 5 | Find Job keeps the sidebar | Sidebar links to the Applicant job-search route. Search, filters, saved-job feedback, and pagination use the shared job search inside the Applicant layout. |
| 5 | Remove duplicate Employer Post a Job | Header shortcut remains removed. The dashboard action is retained. |
| 6 | Delete rejected Employer jobs | Confirmation and ownership checks are present. Jobs are soft-deleted, and existing application history remains readable. |
| 6 | Delete rejected Employer applications | Confirmation is shown. Only rejected applications may be removed, and only from that company's list. Applicant and Admin history remain intact. |
| 7 | Interview date, mode and details | Date/time picker, Online/Face to Face, meeting URL/address and shared preparation notes are saved. Applicant and Employer pages show the details. |
| 7 | Admin changes only circled user Status | Role, identity and contact data are read-only. The backend accepts Status changes only, including when extra fields are submitted. |
| 7 | Applicant verification information | Existing full read-only profile summary remains in Admin User Details. |
| 7 | Last login | Password and mocked Google login tests verify timestamps. Historical values are not invented. |
| 7 | Admin Applications works | Employer and Admin-posted applications remain included with status filtering. |
| 7 | Optional messaging | Existing application conversations remain available to the applicant, hiring company and Admin. Sending is allowed under review; other statuses preserve read-only history. |
| 8 | Delete each user with confirmation | Admin can soft-delete other users; self-deletion is blocked. Existing application records retain the user's identity for review. Deleted accounts cannot continue an authenticated session or re-enter through Google sign-in. |
| 8 | Delete rejected records in Admin | Rejected jobs and rejected companies have confirmation actions. Non-rejected records are rejected by these delete endpoints. |
| 8 | Seminar design and speaker editing | A separate Additional Speakers section supports up to 10 extra names, positions and companies. Add/remove controls were tested in the browser. Existing seminars, including Employer-created seminars, can be edited by Admin. Speaker changes reach the public seminar page. Stored times are formatted correctly for editing, and timezones are validated. |

## Verification and limits

- Full isolated regression run: 33 tests and 1,228 assertions passed, including preview exports.
- Production asset build, Blade compilation and whitespace checks passed.
- The new nullable fields migration was applied successfully to local MySQL. No live users, jobs, or applications were deleted during verification.
- Browser checks used synthetic records. They covered the Applicant job-search shell, mobile resume preview, speaker add/remove controls, and a delete confirmation that was cancelled.
- Real SMTP delivery and live Google OAuth are outside the isolated tests. Existing application-enabled settings, job deadlines, approval and expiry rules continue to control whether a job accepts applications.

## Seminar design follow-up on November 25

The seminar editor now has a section navigator, grouped Overview/Speakers/Schedule/Registration cards, and a persistent save/cancel bar. The unified Speakers section contains the lead speaker and up to 10 additional speakers, with a live count, clear labels and add/remove controls. Stable entry keys keep names and positions attached to the correct speaker after removing an entry in the middle. Existing lead-speaker photos are shown and retained when no replacement is selected.

Public and Admin seminar details now use consistent speaker cards. Listings, Applicant registration details, confirmation email templates and attendance exports include all speaker names. Regression checks cover a single speaker, multiple speakers, editing, removal, maximum count and empty-name validation. Synthetic browser checks verified the editor and public cards at mobile widths of 320px and 375px, along with the middle-entry removal behavior.
