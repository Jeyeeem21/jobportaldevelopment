<?php
namespace App\Services;
use App\Models\SeminarRegistration;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
class SeminarCertificateService {
    public function generate(SeminarRegistration $registration, bool $force=false): SeminarRegistration {
        $registration->loadMissing(['applicant','seminar.certificate']);
        if ($registration->status !== 'attended') throw new \RuntimeException('Only attendees can receive a certificate.');
        $certificate = $registration->seminar?->certificate;
        if (!$certificate?->is_enabled) throw new \RuntimeException('Certificate configuration is missing or disabled.');
        if (!$force && $registration->certificate_generated_at && $registration->certificate_path && Storage::disk('public')->exists($registration->certificate_path)) return $registration;
        $number = $registration->certificate_number ?: $this->number($registration);
        $pdf = Pdf::loadView('certificates.seminar', compact('registration','certificate') + ['certificateNumber'=>$number])->setPaper('a4','landscape');
        $path = "seminars/{$registration->seminar_id}/certificates/{$number}.pdf";
        if ($force && $registration->certificate_path) Storage::disk('public')->delete($registration->certificate_path);
        Storage::disk('public')->put($path, $pdf->output());
        $registration->update(['certificate_number'=>$number,'certificate_path'=>$path,'certificate_generated_at'=>now(),'certificate_generation_failed_at'=>null,'certificate_generation_error'=>null]);
        return $registration->fresh(['applicant','seminar.certificate']);
    }
    private function number(SeminarRegistration $registration): string {
        do { $number='CERT-'.now()->format('Y').'-'.$registration->seminar_id.'-'.strtoupper(Str::random(8)); }
        while (SeminarRegistration::where('certificate_number',$number)->exists());
        return $number;
    }
}
