<?php

namespace App\Http\Controllers\Applicant;

use App\Http\Controllers\Controller;
use App\Mail\SeminarRegistrationConfirmationMail;
use App\Models\Seminar;
use App\Models\SeminarRegistration;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\View\View;


class SeminarRegistrationController extends Controller
{
    public function index(Request $request): View
    {
        $registrations = SeminarRegistration::query()
            ->select('seminar_registrations.*')
            ->join('seminars as registration_seminars', 'registration_seminars.id', '=', 'seminar_registrations.seminar_id')
            ->with('seminar')
            ->where('applicant_id', $request->user()->id)
            ->orderBy('registration_seminars.title')
            ->paginate(12);

        return view(
            'applicant.seminars.index',
            compact('registrations')
        );
    }

    public function store(
        Request $request,
        Seminar $seminar
    ): RedirectResponse {
        abort_unless(
            $request->user()->isApplicant(),
            403
        );

        $seminar->loadCount([
            'activeRegistrations as registrations_count',
        ]);

        abort_unless(
            $seminar->is_registration_open,
            422,
            'Registration for this seminar is closed.'
        );

        $existing = SeminarRegistration::query()
            ->where('seminar_id', $seminar->id)
            ->where('applicant_id', $request->user()->id)
            ->first();

        if ($existing) {
            return redirect()
                ->route('applicant.seminars.show', $existing)
                ->with('info', 'You are already registered for this seminar.');
        }

        $registration = DB::transaction(function () use (
            $request,
            $seminar
        ): SeminarRegistration {
            $lockedSeminar = Seminar::query()
                ->whereKey($seminar->id)
                ->lockForUpdate()
                ->firstOrFail();

            abort_unless(
                $lockedSeminar->status === 'published'
                && ! $lockedSeminar->registration_deadline?->isPast()
                && ! $lockedSeminar->seminar_date->isPast(),
                422,
                'Registration for this seminar is closed.'
            );

            $duplicate = SeminarRegistration::query()
                ->where('seminar_id', $lockedSeminar->id)
                ->where('applicant_id', $request->user()->id)
                ->first();

            if ($duplicate) {
                return $duplicate;
            }

            if ($lockedSeminar->capacity) {
                $activeCount = SeminarRegistration::query()
                    ->where('seminar_id', $lockedSeminar->id)
                    ->whereNotIn('status', ['cancelled'])
                    ->count();

                abort_if(
                    $activeCount >= $lockedSeminar->capacity,
                    422,
                    'This seminar is already full.'
                );
            }

            return SeminarRegistration::query()->create([
                'seminar_id' => $lockedSeminar->id,
                'applicant_id' => $request->user()->id,
                'registration_no' => $this->generateRegistrationNumber(),
                'status' => 'registered',
                'registered_at' => now(),
            ]);
        }, 3);

        Mail::to($request->user()->email)
            ->queue(
                (new SeminarRegistrationConfirmationMail(
                    $registration->fresh([
                        'seminar',
                        'applicant',
                    ])
                ))->afterCommit()
            );

        return redirect()
            ->route(
                'applicant.seminars.show',
                $registration
            )
            ->with(
                'success',
                'Seminar registration completed successfully. A confirmation email has been queued.'
            );
    }

    public function show(
        Request $request,
        SeminarRegistration $registration
    ): View {
        abort_unless(
            $registration->applicant_id === $request->user()->id,
            403
        );

        $registration->load('seminar');

        return view(
            'applicant.seminars.show',
            compact('registration')
        );
    }

    public function cancel(
        Request $request,
        SeminarRegistration $registration
    ): RedirectResponse {
        abort_unless(
            $registration->applicant_id === $request->user()->id,
            403
        );

        abort_if(
            in_array(
                $registration->status,
                ['attended', 'absent', 'cancelled'],
                true
            ),
            422,
            'This registration can no longer be cancelled.'
        );

        $registration->update([
            'status' => 'cancelled',
            'cancelled_at' => now(),
        ]);

        return back()->with(
            'success',
            'Seminar registration cancelled successfully.'
        );
    }

    private function generateRegistrationNumber(): string
    {
        do {
            $number = 'SEM-'
                .now()->format('Ymd')
                .'-'
                .strtoupper(Str::random(7));
        } while (
            SeminarRegistration::query()
                ->where('registration_no', $number)
                ->exists()
        );

        return $number;
    }
}
