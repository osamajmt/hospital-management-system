<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class appointment extends Model
{
    //
    protected $fillable = [
        'doctor_id',
        'patient_id',
        'message',
        'status',
        'date',
        'email',
        'phone_Number',
    ];
     public function doctor_profile()
    {
        return $this->belongsTo(doctor_profile::class,'doctor_id');
    }
     public function patient_profile()
    {
        return $this->belongsTo(patient_profile::class,'patient_id');
    }

}
