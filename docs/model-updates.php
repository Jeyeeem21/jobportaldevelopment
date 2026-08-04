<?php
/* Add to App\Models\Seminar */
use Illuminate\Database\Eloquent\Relations\HasOne;
public function certificate(): HasOne { return $this->hasOne(\App\Models\SeminarCertificate::class); }

/* Add to SeminarRegistration::$fillable */
'certificate_number','certificate_path','certificate_generated_at','certificate_emailed_at','certificate_generation_failed_at','certificate_generation_error',

/* Add to SeminarRegistration casts() */
'certificate_generated_at' => 'datetime',
'certificate_emailed_at' => 'datetime',
'certificate_generation_failed_at' => 'datetime',
