<?php

namespace App\Http\Controllers\Applicant;

use App\Http\Controllers\Controller;
use App\Models\Job;
use App\Models\SavedJob;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SavedJobController extends Controller
{
    public function index(Request $request): View
    {
        $savedJobs = $request->user()
            ->savedJobs()
            ->whereHas('job', fn ($query) => $query->published())
            ->select('saved_jobs.*')
            ->join('jobs as saved_job_posts', 'saved_job_posts.id', '=', 'saved_jobs.job_id')
            ->with([
                'job.company',
                'job.category',
                'job.jobType',
                'job.workSetup',
            ])
            ->orderBy('saved_job_posts.title')
            ->get();

        return view('applicant.saved-jobs.index', compact('savedJobs'));
    }

    public function store(Request $request, Job $job): RedirectResponse|\Illuminate\Http\JsonResponse
    {
        abort_unless(Job::query()->published()->whereKey($job->id)->exists(), 404);
        $request->user()->savedJobs()->firstOrCreate([
            'job_id' => $job->id,
        ]);
        $request->user()->unsetRelation('savedJobs');

        if ($request->expectsJson()) {
            return response()->json(['saved' => true, 'job_id' => $job->id]);
        }

        return back()->with('success', 'Job saved successfully.');
    }

    public function destroy(Request $request, SavedJob $savedJob): RedirectResponse
    {
        abort_unless($savedJob->user_id === $request->user()->id, 403);

        $savedJob->delete();
        $request->user()->unsetRelation('savedJobs');

        return back()->with('success', 'Job removed from saved jobs.');
    }
}
