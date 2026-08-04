<?php
namespace App\Http\Requests\Admin;
use Illuminate\Foundation\Http\FormRequest;
class SaveSeminarCertificateRequest extends FormRequest {
    public function authorize(): bool { return $this->user()?->isAdmin() === true; }
    protected function prepareForValidation(): void { $this->merge(['is_enabled'=>$this->boolean('is_enabled')]); }
    public function rules(): array { return [
        'title'=>['required','string','max:255'],'certificate_text'=>['nullable','string','max:5000'],
        'background_image'=>['nullable','image','mimes:jpg,jpeg,png,webp','max:10240'],
        'signature_image'=>['nullable','image','mimes:jpg,jpeg,png,webp','max:3072'],
        'seal_image'=>['nullable','image','mimes:jpg,jpeg,png,webp','max:3072'],
        'logo_image'=>['nullable','image','mimes:jpg,jpeg,png,webp','max:3072'],
        'signatory_name'=>['nullable','string','max:180'],'signatory_position'=>['nullable','string','max:180'],
        'issued_date'=>['nullable','date'],'is_enabled'=>['boolean'],
        'name_font_size'=>['nullable','integer','min:18','max:80'],'title_font_size'=>['nullable','integer','min:18','max:60'],'body_font_size'=>['nullable','integer','min:10','max:32'],
    ]; }
}
