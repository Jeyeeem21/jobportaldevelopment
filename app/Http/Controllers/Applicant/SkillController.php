<?php

namespace App\Http\Controllers\Applicant;

use App\Http\Controllers\Controller;
use App\Models\ApplicantSkill;
use App\Models\Skill;
use App\Services\SkillMatchingService;
use Illuminate\Http\Request;

class SkillController extends Controller
{
    public function __construct(private readonly SkillMatchingService $matching) {}

    public function index(Request $request)
    {
        return view('applicant.skills.index', [
            'skills' => Skill::where('is_active',true)->orderBy('name')->get(),
            'applicantSkills' => ApplicantSkill::with('skill')
                ->where('user_id',$request->user()->id)
                ->orderByDesc('years_experience')
                ->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'skill_id' => ['required','exists:skills,id'],
            'proficiency_level' => ['required','in:beginner,intermediate,advanced,expert'],
            'years_experience' => ['nullable','numeric','min:0','max:60'],
        ]);

        ApplicantSkill::updateOrCreate(
            ['user_id'=>$request->user()->id,'skill_id'=>$data['skill_id']],
            [
                'proficiency_level'=>$data['proficiency_level'],
                'years_experience'=>$data['years_experience'] ?? null,
            ]
        );

        $this->matching->refreshApplicantScores($request->user());

        return back()->with('success','Skill saved and recommendations updated.');
    }

    public function destroy(Request $request, ApplicantSkill $applicantSkill)
    {
        abort_unless((int)$applicantSkill->user_id === (int)$request->user()->id,403);
        $applicantSkill->delete();
        $this->matching->refreshApplicantScores($request->user());

        return back()->with('success','Skill removed.');
    }
}
