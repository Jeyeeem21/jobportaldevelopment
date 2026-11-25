<?php
namespace App\Http\Controllers\Applicant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;
class JobController extends Controller
{
    public function index(Request $request): View
    {
        return app(\App\Http\Controllers\Public\JobController::class)->index($request);
    }
}
