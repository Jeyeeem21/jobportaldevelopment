<?php

namespace App\Http\Controllers\Employer;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\TalentSearchService;
use Illuminate\View\View;

class TalentSearchController extends Controller
{
    public function __construct(private readonly TalentSearchService $talents)
    {
    }

    public function index(): View
    {
        return view('employer.talents.index', [
            'applicants' => $this->talents->search(),
        ]);
    }

    public function show(User $applicant): View
    {
        return view('employer.talents.show', [
            'applicant' => $this->talents->visibleApplicant($applicant),
        ]);
    }
}
