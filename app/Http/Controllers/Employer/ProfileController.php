<?php

namespace App\Http\Controllers\Employer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Employer\UpdateEmployerProfileRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('employer.profile.edit', [
            'user' => $request->user()->load('employerProfile.company'),
            'profile' => $request->user()->employerProfile,
        ]);
    }

    public function update(UpdateEmployerProfileRequest $request): RedirectResponse
    {
        $user = $request->user();

        DB::transaction(function () use ($request, $user): void {
            $data = $request->safe()->only([
                'first_name',
                'middle_name',
                'last_name',
                'phone',
            ]);

            if ($request->boolean('remove_avatar') && $user->avatar) {
                Storage::disk('public')->delete($user->avatar);
                $data['avatar'] = null;
            }

            if ($request->hasFile('avatar')) {
                if ($user->avatar) {
                    Storage::disk('public')->delete($user->avatar);
                }

                $data['avatar'] = $request
                    ->file('avatar')
                    ->store("avatars/employers/{$user->id}", 'public');
            }

            $user->update($data);

            $user->employerProfile()->updateOrCreate(
                ['user_id' => $user->id],
                [
                    'position' => $request->validated('position'),
                    'department' => $request->validated('department'),
                    'is_primary_contact' => $request->boolean('is_primary_contact'),
                ]
            );
        });

        return back()->with('success', 'Employer profile updated successfully.');
    }
}
