<?php
// ADD this import to app/Models/Job.php if Seminar is not in the same App\Models namespace:
// use App\Models\Seminar;

// ADD this method inside the Job class:
public function seminar()
{
    return $this->belongsTo(Seminar::class);
}
