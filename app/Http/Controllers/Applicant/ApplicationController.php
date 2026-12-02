<?php

namespace App\Http\Controllers\Applicant;

use App\Http\Controllers\Controller;
use App\Models\JobApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ApplicationController extends Controller
{
    public function index(Request $request): View
    {
        $applications = $request->user()
            ->applications()
            ->whereNull('applicant_deleted_at')
            ->with([
                'job.company',
                'job.jobType',
                'job.workSetup',
                'resume',
            ])
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('job_applications.status', $request->status);
            })
            ->select('job_applications.*')
            ->join('jobs as application_jobs', 'application_jobs.id', '=', 'job_applications.job_id')
            ->orderBy('application_jobs.title')
            ->get();

        return view('applicant.applications.index', compact('applications'));
    }

    public function show(Request $request, JobApplication $application): View
    {
        abort_unless($application->applicant_id === $request->user()->id, 403);
        abort_if($application->applicant_deleted_at, 404);

        $application->load([
            'job.company',
            'job.category',
            'job.jobType',
            'job.workSetup',
            'resume',
            'statusHistories.changedBy',
        ]);

        return view('applicant.applications.show', compact('application'));
    }

    public function destroy(Request $request, JobApplication $application)
    {
        abort_unless((int) $application->applicant_id === (int) $request->user()->id, 403);
        DB::transaction(function () use ($application): void {
            $current = JobApplication::query()->lockForUpdate()->findOrFail($application->id);
            abort_if($current->status === 'hired', 422, 'Hired applications cannot be removed from your history.');
            $current->forceFill(['applicant_deleted_at' => now()])->save();
        });

        return redirect()->route('applicant.applications.index')->with('success', 'Application removed from your history.');
    }
}
