<?php

namespace Tests\Feature;

use App\Models\Seminar;
use App\Models\SeminarRegistration;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeminarAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_registered_applicant_can_join_from_their_registration_when_access_is_open(): void
    {
        $applicant = User::create([
            'first_name' => 'Seminar',
            'last_name' => 'Applicant',
            'email' => 'seminar-applicant@example.test',
            'password' => 'password',
            'role' => 'applicant',
            'status' => 'active',
        ]);

        $start = now('Asia/Manila')->addMinutes(10)->startOfMinute();
        $seminar = Seminar::create([
            'title' => 'Applicant Access Seminar',
            'slug' => 'applicant-access-seminar',
            'speaker_name' => 'Portal Trainer',
            'description' => 'Seminar access test.',
            'seminar_date' => $start->toDateString(),
            'start_time' => $start->format('H:i'),
            'end_time' => $start->copy()->addHour()->format('H:i'),
            'timezone' => 'Asia/Manila',
            'meeting_link' => 'https://example.test/seminar-room',
            'status' => 'published',
        ]);

        $registration = SeminarRegistration::create([
            'seminar_id' => $seminar->id,
            'applicant_id' => $applicant->id,
            'registration_no' => 'SEM-ACCESS-001',
            'status' => 'registered',
            'registered_at' => now(),
        ]);

        $this->actingAs($applicant)
            ->get(route('applicant.seminars.index'))
            ->assertOk()
            ->assertSee('Browse Seminars')
            ->assertSee('Join now');

        $this->get(route('applicant.seminars.show', $registration))
            ->assertOk()
            ->assertSee('Join Seminar');
    }

    public function test_registered_applicant_is_told_when_the_meeting_link_is_not_ready(): void
    {
        $applicant = User::create([
            'first_name' => 'Link',
            'last_name' => 'Applicant',
            'email' => 'link-applicant@example.test',
            'password' => 'password',
            'role' => 'applicant',
            'status' => 'active',
        ]);

        $start = now('Asia/Manila')->addMinutes(10)->startOfMinute();
        $seminar = Seminar::create([
            'title' => 'Pending Link Seminar',
            'slug' => 'pending-link-seminar',
            'speaker_name' => 'Portal Trainer',
            'description' => 'Seminar access test.',
            'seminar_date' => $start->toDateString(),
            'start_time' => $start->format('H:i'),
            'end_time' => $start->copy()->addHour()->format('H:i'),
            'timezone' => 'Asia/Manila',
            'status' => 'published',
        ]);

        $registration = SeminarRegistration::create([
            'seminar_id' => $seminar->id,
            'applicant_id' => $applicant->id,
            'registration_no' => 'SEM-LINK-001',
            'status' => 'registered',
            'registered_at' => now(),
        ]);

        $this->actingAs($applicant)
            ->get(route('applicant.seminars.show', $registration))
            ->assertOk()
            ->assertSee('Meeting Link Not Yet Available');
    }
}
