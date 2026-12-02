<?php

namespace App\Http\Controllers;

use App\Models\JobApplication;
use App\Models\Resume;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ResumeDownloadController extends Controller
{
    public function own(Request $request, Resume $resume): StreamedResponse
    {
        abort_unless((int) $resume->user_id === (int) $request->user()->id, 403);
        return $this->download($resume);
    }

    public function view(Request $request, Resume $resume): View
    {
        abort_unless((int) $resume->user_id === (int) $request->user()->id, 403);
        return $this->renderPreview(
            $resume,
            'layouts.applicant',
            route('applicant.resumes.index'),
            route('applicant.resumes.download', $resume),
            route('applicant.resumes.preview', $resume),
        );
    }

    private function renderPreview(Resume $resume, string $layout, string $backUrl, string $downloadUrl, string $previewUrl): View
    {
        $disk = $this->disk($resume);
        $extension = strtolower(pathinfo($resume->file_name ?: $resume->file_path, PATHINFO_EXTENSION));
        $paragraphs = [];
        if ($extension === 'docx') {
            $zip = new \ZipArchive();
            if ($zip->open($disk->path($resume->file_path)) === true) {
                $stat = $zip->statName('word/document.xml');
                if ($stat && $stat['size'] <= 10 * 1024 * 1024) {
                    $xml = $zip->getFromName('word/document.xml');
                    $document = new \DOMDocument();
                    if (@$document->loadXML($xml, LIBXML_NONET)) {
                        $xpath = new \DOMXPath($document);
                        $xpath->registerNamespace('w', 'http://schemas.openxmlformats.org/wordprocessingml/2006/main');
                        foreach ($xpath->query('//w:body//w:p') as $paragraph) {
                            $text = '';
                            foreach ($xpath->query('.//w:t|.//w:tab|.//w:br', $paragraph) as $part) {
                                $text .= $part->localName === 't' ? $part->textContent : ' ';
                            }
                            if (trim($text) !== '') $paragraphs[] = $text;
                        }
                    }
                }
                $zip->close();
            }
        }
        return view('applicant.resumes.view', compact('resume', 'extension', 'paragraphs', 'layout', 'backUrl', 'downloadUrl', 'previewUrl'));
    }

    public function preview(Request $request, Resume $resume): StreamedResponse
    {
        abort_unless((int) $resume->user_id === (int) $request->user()->id, 403);
        return $this->inlinePdf($resume);
    }

    private function inlinePdf(Resume $resume): StreamedResponse
    {
        abort_unless(strtolower(pathinfo($resume->file_name ?: $resume->file_path, PATHINFO_EXTENSION)) === 'pdf', 415);
        return $this->disk($resume)->response($resume->file_path, $resume->file_name, [
            'Content-Type' => 'application/pdf', 'X-Content-Type-Options' => 'nosniff',
        ], 'inline');
    }

    private function disk(Resume $resume)
    {
        $disk = Storage::disk('local')->exists($resume->file_path) ? Storage::disk('local') : Storage::disk('public');
        abort_unless($disk->exists($resume->file_path), 404);
        return $disk;
    }

    public function application(Request $request, JobApplication $application): StreamedResponse
    {
        return $this->download($this->applicationResume($request, $application));
    }

    public function viewApplication(Request $request, JobApplication $application): View
    {
        $resume = $this->applicationResume($request, $application);
        [$layout, $backRoute] = match ($request->user()->role) {
            'admin' => ['layouts.admin', 'admin.applications.show'],
            'employer' => ['layouts.employer', 'employer.applicants.show'],
            default => ['layouts.applicant', 'applicant.applications.show'],
        };

        return $this->renderPreview(
            $resume,
            $layout,
            route($backRoute, $application),
            route('applications.resumes.download', $application),
            route('applications.resumes.preview', $application),
        );
    }

    public function previewApplication(Request $request, JobApplication $application): StreamedResponse
    {
        return $this->inlinePdf($this->applicationResume($request, $application));
    }

    private function applicationResume(Request $request, JobApplication $application): Resume
    {
        $application->loadMissing('resume', 'job');
        $user = $request->user();
        $allowed = $user->role === 'admin'
            || ($user->role === 'applicant' && (int) $application->applicant_id === (int) $user->id)
            || ($user->role === 'employer'
                && $user->employerProfile?->company_id
                && (int) $application->job?->company_id === (int) $user->employerProfile->company_id);

        abort_unless($allowed, 403);
        abort_unless($application->resume, 404);

        return $application->resume;
    }

    public function talent(Request $request, Resume $resume): StreamedResponse
    {
        abort_unless(in_array($request->user()->role, ['admin','employer'], true), 403);
        $resume->loadMissing('user.applicantProfile');
        abort_unless(
            $resume->is_public
            && $resume->user?->role === 'applicant'
            && $resume->user?->status === 'active'
            && $resume->user?->applicantProfile?->is_searchable,
            404
        );
        return $this->download($resume);
    }

    private function download(Resume $resume): StreamedResponse
    {
        $disk = Storage::disk('local')->exists($resume->file_path) ? 'local' : 'public';
        abort_unless(Storage::disk($disk)->exists($resume->file_path), 404);
        return Storage::disk($disk)->download($resume->file_path, $resume->file_name ?: basename($resume->file_path));
    }
}
