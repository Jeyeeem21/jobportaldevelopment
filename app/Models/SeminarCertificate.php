<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class SeminarCertificate extends Model {
    protected $fillable = ['seminar_id','title','certificate_text','background_image','signature_image','seal_image','logo_image','signatory_name','signatory_position','issued_date','is_enabled','layout_settings'];
    protected function casts(): array { return ['issued_date'=>'date','is_enabled'=>'boolean','layout_settings'=>'array']; }
    public function seminar(): BelongsTo { return $this->belongsTo(Seminar::class); }
}
