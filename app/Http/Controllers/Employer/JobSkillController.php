<?php

namespace App\Http\Controllers\Employer;

use App\Http\Controllers\Controller;
use App\Models\Job;
use App\Models\Skill;
use App\Services\SkillMatchingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class JobSkillController extends Controller
{
    public function __construct(private readonly SkillMatchingService $matching) {}

    public function edit(Request $request, Job $job)
    {
        $this->authorizeJob($request,$job);
        $job->load('jobSkills.skill');

        return view('employer.jobs.skills', [
            'job'=>$job,
            'skills'=>Skill::query()->availableForJob($job)->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Job $job)
    {
        $this->authorizeJob($request,$job);

        $data = $request->validate([
            'skills'=>['nullable','array','max:30'],
            'skills.*.skill_id'=>['required','distinct','exists:skills,id'],
            'skills.*.is_required'=>['nullable','boolean'],
            'skills.*.weight'=>['required','integer','min:1','max:5'],
            'skills.*.minimum_proficiency'=>['required','in:beginner,intermediate,advanced,expert'],
            'skills.*.minimum_years_experience'=>['nullable','numeric','min:0','max:60'],
        ]);

        DB::transaction(function () use ($job,$data) {
            $job->jobSkills()->delete();

            foreach ($data['skills'] ?? [] as $skill) {
                $job->jobSkills()->create([
                    'skill_id'=>$skill['skill_id'],
                    'is_required'=>(bool)($skill['is_required'] ?? false),
                    'weight'=>$skill['weight'],
                    'minimum_proficiency'=>$skill['minimum_proficiency'],
                    'minimum_years_experience'=>$skill['minimum_years_experience'] ?? null,
                ]);
            }
        });

        $this->matching->refreshJobScores($job);

        return back()->with('success','Job skills saved.');
    }

    private function authorizeJob(Request $request, Job $job): void
    {
        $companyId = $request->user()->employerProfile?->company_id;
        abort_unless($companyId && (int)$job->company_id === (int)$companyId,403);
    }
}
