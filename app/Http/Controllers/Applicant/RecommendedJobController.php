<?php

namespace App\Http\Controllers\Applicant;

use App\Http\Controllers\Controller;
use App\Services\SkillMatchingService;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class RecommendedJobController extends Controller
{
    public function __construct(private readonly SkillMatchingService $matching) {}

    public function index(Request $request)
    {
        $recommendedJobs = $this->matching->recommendedJobs($request->user(), PHP_INT_MAX);

        if ($request->filled('q')) {
            $search = mb_strtolower(trim((string) $request->q));
            $recommendedJobs = $recommendedJobs->filter(function ($job) use ($search) {
                return str_contains(mb_strtolower((string) $job->title), $search)
                    || str_contains(mb_strtolower((string) $job->company?->name), $search)
                    || str_contains(mb_strtolower((string) $job->location), $search)
                    || $job->jobSkills->contains(fn ($jobSkill) => str_contains(mb_strtolower((string) $jobSkill->skill?->name), $search));
            })->values();
        }

        $page = max(1, (int) $request->input('page', 1));
        $perPage = 12;
        $recommendedJobs = new LengthAwarePaginator(
            $recommendedJobs->forPage($page, $perPage)->values(),
            $recommendedJobs->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('applicant.jobs.recommended', compact('recommendedJobs'));
    }
}
