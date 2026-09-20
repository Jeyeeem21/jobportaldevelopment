<?php

namespace App\Http\Controllers\Applicant;

use App\Http\Controllers\Controller;
use App\Http\Requests\Applicant\UpdatePasswordRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function edit(Request $request): View
    {
        $user = $request->user()->load(['applicantProfile', 'resumes']);

        return view('applicant.settings.edit', [
            'user' => $user,
        ]);
    }

    public function updatePassword(UpdatePasswordRequest $request): RedirectResponse
    {
        $request->user()->update([
            'password' => $request->validated('password'),
        ]);

        return back()->with('success', 'Password updated successfully.');
    }

    public function updateVisibility(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'public_resume_id' => [
                'nullable',
                'integer',
                Rule::exists('resumes', 'id')->where(fn ($q) => $q->where('user_id', $user->id)),
            ],
        ]);

        DB::transaction(function () use ($request, $user, $validated): void {
            $profile = $user->applicantProfile()->firstOrCreate(
                ['user_id' => $user->id],
                ['is_searchable' => false, 'skills_public' => false]
            );

            $profile->update([
                'is_searchable' => $request->boolean('is_searchable'),
                'skills_public' => $request->boolean('skills_public'),
            ]);

            $user->resumes()->update(['is_public' => false]);

            if (! empty($validated['public_resume_id'])) {
                $user->resumes()
                    ->whereKey($validated['public_resume_id'])
                    ->update(['is_public' => true]);
            }
        });

        return back()->with('success', 'Talent visibility settings updated.');
    }
}
