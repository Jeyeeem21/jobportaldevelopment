<?php

namespace App\Http\Controllers;

use App\Models\JobApplication;
use App\Models\Resume;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ResumeDownloadController extends Controller
{
    public function own(Request $request, Resume $resume): StreamedResponse
    {
        abort_unless((int) $resume->user_id === (int) $request->user()->id, 403);
        return $this->download($resume);
    }

    public function view(Request $request, Resume $resume)
    {
        abort_unless((int) $resume->user_id === (int) $request->user()->id, 403);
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
        return view('applicant.resumes.view', compact('resume', 'extension', 'paragraphs'));
    }

    public function preview(Request $request, Resume $resume): StreamedResponse
    {
        abort_unless((int) $resume->user_id === (int) $request->user()->id, 403);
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
        $application->loadMissing('resume', 'job');
        abort_unless($application->resume, 404);

        $user = $request->user();
        $allowed = $user->role === 'admin'
            || ($user->role === 'applicant' && (int) $application->applicant_id === (int) $user->id)
            || ($user->role === 'employer' && (int) $application->job?->company_id === (int) $user->employerProfile?->company_id);

        abort_unless($allowed, 403);
        return $this->download($application->resume);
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
