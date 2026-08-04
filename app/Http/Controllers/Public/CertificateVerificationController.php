<?php
namespace App\Http\Controllers\Public;
use App\Http\Controllers\Controller;
use App\Models\SeminarRegistration;
use Illuminate\View\View;
class CertificateVerificationController extends Controller {
    public function show(string $certificateNumber): View {
        $registration=SeminarRegistration::with(['applicant','seminar'])->where('certificate_number',$certificateNumber)->whereNotNull('certificate_generated_at')->firstOrFail();
        return view('certificates.verify',compact('registration'));
    }
}
