<?php

/*
|--------------------------------------------------------------------------
| Add to App\Models\User
|--------------------------------------------------------------------------
*/

use Illuminate\Database\Eloquent\Relations\HasMany;

public function seminarRegistrations(): HasMany
{
    return $this->hasMany(
        \App\Models\SeminarRegistration::class,
        'applicant_id'
    );
}

/*
|--------------------------------------------------------------------------
| Seminar and SeminarRegistration relationships are already included
| in their respective model files.
|--------------------------------------------------------------------------
*/
