<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\GenerateSeminarCertificateJob;
use App\Models\Seminar;
use Illuminate\Http\RedirectResponse;

class SeminarCertificateController extends Controller
{
    public function emailUnsent(Seminar $seminar): RedirectResponse
    {
        $ids = $seminar->registrations()
            ->where('status', 'attended')
            ->whereNotNull('certificate_generated_at')
            ->whereNotNull('certificate_path')
            ->whereNull('certificate_emailed_at')
            ->pluck('id');

        if ($ids->isEmpty()) {
            return back()->with('info', 'No issued certificates are waiting to be emailed.');
        }

        foreach ($ids as $id) {
            GenerateSeminarCertificateJob::dispatch($id)->afterCommit();
        }

        return back()->with('success', $ids->count().' certificate email(s) queued.');
    }
}
