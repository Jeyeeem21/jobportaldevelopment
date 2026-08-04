<?php

namespace App\Http\Controllers\Applicant;

use App\Http\Controllers\Controller;
use App\Http\Requests\Applicant\UpdateProfileRequest;
use App\Models\City;
use App\Models\Country;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        $user = $request->user()->load('applicantProfile');

        return view('applicant.profile.edit', [
            'user' => $user,
            'profile' => $user->applicantProfile,
            'countries' => Country::query()
                ->where('is_active', true)
                ->orderBy('name')
                ->get(),
            'cities' => City::query()
                ->with('region')
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function update(UpdateProfileRequest $request): RedirectResponse
    {
        $user = $request->user();

        DB::transaction(function () use ($request, $user): void {
            $userData = $request->safe()->only([
                'first_name',
                'middle_name',
                'last_name',
                'phone',
                'email',
            ]);

            if ($request->boolean('remove_avatar') && $user->avatar) {
                Storage::disk('public')->delete($user->avatar);
                $userData['avatar'] = null;
            }

            if ($request->hasFile('avatar')) {
                if ($user->avatar) {
                    Storage::disk('public')->delete($user->avatar);
                }

                $userData['avatar'] = $request
                    ->file('avatar')
                    ->store("avatars/applicants/{$user->id}", 'public');
            }

            $user->update($userData);

            $profileData = $request->safe()->only([
                'headline',
                'professional_summary',
                'date_of_birth',
                'gender',
                'address',
                'city_id',
                'country_id',
                'postal_code',
                'current_salary',
                'expected_salary',
                'years_of_experience',
                'employment_status',
                'preferred_work_setup',
                'preferred_job_type',
                'willing_to_relocate',
                'is_searchable',
            ]);

            $profileData['willing_to_relocate'] = $request->boolean('willing_to_relocate');
            $profileData['is_searchable'] = $request->boolean('is_searchable');
            $profileData['profile_completion'] = $this->calculateCompletion(
                array_merge($request->validated(), [
                    'avatar' => $userData['avatar'] ?? $user->avatar,
                ])
            );

            $user->applicantProfile()->updateOrCreate(
                ['user_id' => $user->id],
                $profileData
            );
        });

        return back()->with('success', 'Your profile has been updated successfully.');
    }

    private function calculateCompletion(array $data): int
    {
        $fields = [
            'avatar',
            'headline',
            'professional_summary',
            'date_of_birth',
            'gender',
            'address',
            'city_id',
            'country_id',
            'years_of_experience',
            'employment_status',
            'preferred_work_setup',
            'preferred_job_type',
        ];

        $completed = collect($fields)
            ->filter(fn (string $field) => filled($data[$field] ?? null))
            ->count();

        return (int) round(($completed / count($fields)) * 100);
    }
}
