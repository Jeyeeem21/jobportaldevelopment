<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SaveSeminarCertificateRequest;
use App\Jobs\GenerateSeminarCertificateJob;
use App\Models\Seminar;
use App\Models\SeminarCertificate;
use App\Support\AdminActivity;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
class SeminarCertificateController extends Controller {
    public function edit(Seminar $seminar): View {
        $certificate=$seminar->certificate ?? new SeminarCertificate(['title'=>'Certificate of Attendance','issued_date'=>$seminar->seminar_date,'is_enabled'=>true]);
        $seminar->loadCount([
            'registrations as attended_count'=>fn($q)=>$q->where('status','attended'),
            'registrations as generated_count'=>fn($q)=>$q->whereNotNull('certificate_generated_at'),
            'registrations as failed_count'=>fn($q)=>$q->whereNotNull('certificate_generation_failed_at'),
        ]);
        return view('admin.seminars.certificates.edit',compact('seminar','certificate'));
    }
    public function update(SaveSeminarCertificateRequest $request, Seminar $seminar): RedirectResponse {
        $certificate=$seminar->certificate ?? new SeminarCertificate(['seminar_id'=>$seminar->id]);
        $data=$request->safe()->except(['background_image','signature_image','seal_image','logo_image','name_font_size','title_font_size','body_font_size']);
        $data['layout_settings']=['name_font_size'=>(int)$request->input('name_font_size',38),'title_font_size'=>(int)$request->input('title_font_size',34),'body_font_size'=>(int)$request->input('body_font_size',17)];
        foreach (['background_image'=>'seminars/certificates/backgrounds','signature_image'=>'seminars/certificates/signatures','seal_image'=>'seminars/certificates/seals','logo_image'=>'seminars/certificates/logos'] as $field=>$dir) {
            if ($request->hasFile($field)) {
                if ($certificate->{$field}) Storage::disk('public')->delete($certificate->{$field});
                $data[$field]=$request->file($field)->store($dir,'public');
            }
        }
        $certificate->fill($data); $certificate->seminar_id=$seminar->id; $certificate->save();
        AdminActivity::log('seminar.certificate_updated',$seminar,"Updated certificate template for seminar: {$seminar->title}.");
        return back()->with('success','Certificate template saved successfully.');
    }
    public function generateMissing(Seminar $seminar): RedirectResponse { return $this->dispatch($seminar,'missing'); }
    public function regenerateAll(Seminar $seminar): RedirectResponse { return $this->dispatch($seminar,'all'); }
    public function emailUnsent(Seminar $seminar): RedirectResponse { return $this->dispatch($seminar,'unsent'); }
    public function retryFailed(Seminar $seminar): RedirectResponse { return $this->dispatch($seminar,'failed'); }
    private function dispatch(Seminar $seminar,string $mode): RedirectResponse {
        abort_unless($seminar->certificate?->is_enabled,422,'Configure and enable the certificate template first.');
        $query=$seminar->registrations()->where('status','attended');
        if ($mode==='missing') $query->whereNull('certificate_generated_at');
        if ($mode==='unsent') $query->whereNotNull('certificate_generated_at')->whereNull('certificate_emailed_at');
        if ($mode==='failed') $query->whereNotNull('certificate_generation_failed_at');
        $ids=$query->pluck('id');
        if ($ids->isEmpty()) return back()->with('info','No eligible certificate records found.');
        foreach ($ids as $id) GenerateSeminarCertificateJob::dispatch($id,$mode==='all'||$mode==='failed',$mode!=='all')->afterCommit();
        return back()->with('success',$ids->count().' certificate task(s) queued successfully.');
    }
}
