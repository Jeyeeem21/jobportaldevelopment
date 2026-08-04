<?php
namespace App\Http\Controllers\Applicant;
use App\Http\Controllers\Controller;
use App\Models\SeminarRegistration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;
class SeminarCertificateController extends Controller {
    public function download(Request $request, SeminarRegistration $registration): StreamedResponse {
        abort_unless((int)$registration->applicant_id === (int)$request->user()->id,403);
        abort_unless($registration->status === 'attended',403);
        abort_unless($registration->certificate_path && Storage::disk('public')->exists($registration->certificate_path),404);
        return Storage::disk('public')->download($registration->certificate_path,($registration->certificate_number ?: 'seminar-certificate').'.pdf');
    }
}
