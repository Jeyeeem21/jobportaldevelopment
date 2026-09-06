<?php

namespace App\Http\Controllers\Applicant;

use App\Http\Controllers\Controller;
use App\Services\SkillMatchingService;
use Illuminate\Http\Request;

class RecommendedJobController extends Controller
{
    public function __construct(private readonly SkillMatchingService $matching) {}

    public function index(Request $request)
    {
        $recommendedJobs = $this->matching->recommendedJobs($request->user(), 50, 30);

        return view('applicant.jobs.recommended', compact('recommendedJobs'));
    }
}
