<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Job;
use App\Support\AdminActivity;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class JobController extends Controller
{
    public function index(Request $request): View
    {
        $jobs = Job::query()
            ->with(['company', 'category', 'jobType', 'workSetup'])
            ->withCount('applications')
            ->when($request->filled('keyword'), function ($query) use ($request) {
                $keyword = trim((string) $request->keyword);

                $query->where(function ($subQuery) use ($keyword) {
                    $subQuery->where('title', 'like', "%{$keyword}%")
                        ->orWhere('reference_no', 'like', "%{$keyword}%")
                        ->orWhereHas('company', fn ($companyQuery) =>
                            $companyQuery->where('name', 'like', "%{$keyword}%")
                        );
                });
            })
            ->when($request->filled('approval_status'), fn ($query) =>
                $query->where('approval_status', $request->approval_status)
            )
            ->when($request->filled('status'), fn ($query) =>
                $query->withPostingStatus($request->status)
            )
            ->orderBy('title')->get();

        return view('admin.jobs.index', compact('jobs'));
    }

    public function show(Job $job): View
    {
        $job->load([
            'company', 'postedBy', 'category', 'jobType', 'workSetup',
            'experienceLevel', 'educationLevel', 'skills',
        ])->loadCount('applications');

        return view('admin.jobs.show', compact('job'));
    }

    public function reopen(Request $request, Job $job): RedirectResponse
    {
        abort_unless($job->posted_by === $request->user()->id, 403);
        abort_unless($job->approval_status === 'approved' && in_array($job->posting_status, ['closed', 'expired'], true), 422);

        $data = $request->validate(['expires_at' => ['required', 'date_format:Y-m-d\TH:i', 'after:now']]);
        $job->update($data + ['status' => 'published', 'application_deadline' => null, 'published_at' => now()]);
        AdminActivity::log('job.reopened', $job, 'Reopened job: '.$job->title);

        return back()->with('success', 'Job reopened successfully.');
    }

    public function destroy(Request $request, Job $job): RedirectResponse
    {
        abort_unless($job->approval_status === 'rejected' || (
            $job->posted_by === $request->user()->id && in_array($job->posting_status, ['closed', 'expired'], true)
        ), 422, 'Only rejected jobs and your closed or expired job posts can be deleted here.');
        $job->delete();
        AdminActivity::log('job.deleted', $job, 'Deleted job: '.$job->title);
        return redirect()->route('admin.jobs.index')->with('success', 'Job deleted.');
    }

    public function updateApproval(Request $request, Job $job): RedirectResponse
    {
        $data = $request->validate([
            'approval_status' => ['required', Rule::in(['pending', 'approved', 'rejected'])],
            'rejection_reason' => [
                Rule::requiredIf($request->input('approval_status') === 'rejected'),
                'nullable', 'string', 'max:3000',
            ],
            'is_featured' => ['nullable', 'boolean'],
            'is_urgent' => ['nullable', 'boolean'],
        ]);

        $approved = $data['approval_status'] === 'approved';

        $job->update([
            'approval_status' => $data['approval_status'],
            'approved_by' => $approved ? $request->user()->id : null,
            'approved_at' => $approved ? now() : null,
            'rejection_reason' => $data['approval_status'] === 'rejected'
                ? $data['rejection_reason']
                : null,
            'is_featured' => $request->boolean('is_featured'),
            'is_urgent' => $request->boolean('is_urgent'),
            'published_at' => $approved && $job->status === 'published' && ! $job->published_at
                ? now()
                : $job->published_at,
        ]);

        AdminActivity::log(
            'job.'.$data['approval_status'],
            $job,
            ucfirst($data['approval_status'])." job: {$job->title}."
        );

        return back()->with('success', 'Job approval updated successfully.');
    }
}
