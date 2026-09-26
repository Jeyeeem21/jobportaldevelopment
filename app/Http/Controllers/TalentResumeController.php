<?php

namespace App\Http\Controllers;

use App\Models\Resume;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TalentResumeController extends Controller
{
    public function download(Request $request, Resume $resume): StreamedResponse
    {
        abort_unless(in_array($request->user()->role, ['admin', 'employer'], true), 403);

        $resume->load('user.applicantProfile');

        abort_unless(
            $resume->is_public
            && $resume->user?->role === 'applicant'
            && $resume->user?->status === 'active'
            && $resume->user?->applicantProfile?->is_searchable,
            404
        );

        abort_unless(Storage::disk('local')->exists($resume->file_path) || Storage::disk('public')->exists($resume->file_path), 404);

        $disk = Storage::disk('local')->exists($resume->file_path) ? 'local' : 'public';

        return Storage::disk($disk)->download(
            $resume->file_path,
            $resume->file_name ?: basename($resume->file_path)
        );
    }
}
